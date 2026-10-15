<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreBalitaRequest;
use App\Http\Requests\Api\UpdateBalitaRequest;
use App\Http\Resources\BalitaResource;
use App\Models\Balita;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\BalitaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @group 4. Kelola Sasaran
 *
 * Endpoint untuk melihat dan mengelola data dasar/identitas Balita di wilayah Posyandu.
 */
class BalitaController extends Controller
{
    protected $balitaService;

    public function __construct(BalitaService $balitaService)
    {
        $this->balitaService = $balitaService;
    }

    /**
     * Lihat Daftar Balita
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan daftar balita yang terdaftar di sistem.
     * Kader, Bidan, dan Nakes hanya melihat balita di Posyandu mereka.
     * Admin melihat seluruh balita.
     *
     * @queryParam search string nullable Pencarian nama, NIK anak, NIK ortu, atau nama ortu. Example: Budi
     * @queryParam posyandu_id integer nullable Filter berdasarkan ID Posyandu (berguna untuk Admin). Example: 1
     * @queryParam age_range string nullable Filter umur spesifik ('6-23', '12-23', '>23', '0-5'). Example: 6-23
     * @queryParam include_mpasi boolean nullable Sertakan data evaluasi MPASI. Example: true
     * @queryParam sort_by string nullable Urutkan berdasarkan kolom (nama_anak, tgl_lahir, dll). Default: created_at. Example: nama_anak
     * @queryParam sort_dir string nullable Arah urutan (asc/desc). Default: desc. Example: asc
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Data sasaran balita berhasil dimuat.",
     *   "data": {
     *     "current_page": 1,
     *     "data": [
     *       { "nik": "1301021234567890", "nama_anak": "Budi", "posyandu_id": 1 }
     *     ],
     *     "total": 10
     *   }
     * }
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $filters = $request->all();

        $balitas = $this->balitaService->getPaginatedBalita($filters, $user, 15);

        return response()->json([
            'success' => true,
            'message' => 'Daftar sasaran balita berhasil dimuat.',
            'data' => BalitaResource::collection($balitas)->response()->getData(true),
        ], 200);
    }

    /**
     * Tambah Sasaran Balita
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * Mendaftarkan Balita baru ke dalam Posyandu. Hanya Kader dan Bidan yang dapat mengakses ini.
     * Dibatasi batas usia maksimal 59 bulan (-60 months).
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Data Balita berhasil didaftarkan.",
     *   "data": {
     *       "nik": "1301021234567890",
     *       "nama_anak": "Budi",
     *       "jenis_kelamin": "L",
     *       "tgl_lahir": "2023-01-01"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Data tidak valid.",
     *   "errors": { "tgl_lahir": ["Tanggal lahir tidak boleh lebih dari 60 bulan yang lalu."] }
     * }
     */
    public function store(StoreBalitaRequest $request)
    {
        $data = $request->validated();
        $balita = $this->balitaService->storeBalita($data, auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Data balita berhasil didaftarkan.',
            'data' => new BalitaResource($balita),
        ], 201);
    }

    /**
     * Pulihkan & Mutasi Balita (Restore)
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * Mengembalikan data balita yang sebelumnya dihapus (soft delete) untuk didaftarkan ke Posyandu baru.
     * Berguna untuk kasus balita yang pindah domisili antar posyandu dalam satu aplikasi.
     *
     * @bodyParam nik string required NIK Balita (16 digit) yang sudah ada di database namun non-aktif. Example: 1301021234567890
     * @bodyParam posyandu_id integer required ID Posyandu tujuan yang baru. Example: 2
     *
     * @response 200 { "success": true, "message": "Data balita berhasil diaktifkan kembali dan dipindahkan.", "data": {} }
     * @response 403 { "success": false, "message": "Akses ditolak. Anda tidak terdaftar di Posyandu tujuan." }
     * @response 422 { "success": false, "message": "Validasi gagal." }
     */
    public function restoreMutasi(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'nik' => 'required|string|digits:16',
            'posyandu_id' => 'required|exists:posyandus,id,deleted_at,NULL',
            // Isian form pendaftaran yang ikut diperbarui (dulu dibuang diam-diam).
            'alamat_lengkap' => 'nullable|string',
            'hp_ortu' => 'nullable|string|max:20',
        ]);

        $this->checkPosyanduAccess($request->posyandu_id);

        $balita = Balita::withoutGlobalScopes()->onlyTrashed()->where('nik', $request->nik)->firstOrFail();
        
        // Data yang terhapus karena lulus usia balita tidak boleh diaktifkan kembali.
        if (Carbon::parse($balita->tgl_lahir)->lte(Balita::batasLahirKelulusan())) {
            return response()->json([
                'success' => false,
                'message' => 'Anak ini sudah melewati usia balita (60 bulan) sehingga tidak dapat diaktifkan kembali.',
            ], 422);
        }

        DB::transaction(function () use ($balita, $request) {
            $balita->forceFill(['alasan_hapus' => null]);
            $balita->restore();
            $balita->update(array_filter([
                'posyandu_id' => $request->posyandu_id,
                // Wilayah ikut posyandu tujuan.
                'nagari_id' => Posyandu::whereKey($request->posyandu_id)->value('nagari_id'),
                'alamat_lengkap' => $request->input('alamat_lengkap'),
                'hp_ortu' => $request->input('hp_ortu'),
                'updated_by' => auth()->id(),
            ], fn ($v) => $v !== null && $v !== ''));
        });

        return response()->json([
            'success' => true,
            'message' => 'Data balita berhasil diaktifkan kembali dan dipindahkan.',
            'data' => new BalitaResource($balita),
        ], 200);
    }

    /**
     * Detail Profil Balita
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan detail satu balita beserta relasi posyandu.
     *
     * @urlParam id integer required ID Balita.
     *
     * @response 200 { "success": true, "message": "Detail balita berhasil dimuat.", "data": {} }
     */
    public function show($id)
    {
        $balita = $this->balitaService->getBalitaById($id, auth()->user());

        return response()->json([
            'success' => true,
            'data' => new BalitaResource($balita),
        ], 200);
    }

    /**
     * Revisi Identitas Balita
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * Memperbarui data sasaran balita (Menggunakan UpdateBalitaRequest).
     *
     * @urlParam id integer required ID asli balita yang mau diedit.
     *
     * @response 200 { "success": true, "message": "Data Balita berhasil diperbarui.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function update(UpdateBalitaRequest $request, $id)
    {
        // Tetap cek di controller sebelum masuk service
        $balita = Balita::findOrFail($id);
        $this->checkPosyanduAccess($balita->posyandu_id);

        $data = $request->validated();
        $balita = $this->balitaService->updateBalita($balita, $data, auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Data balita berhasil diperbarui.',
            'data' => new BalitaResource($balita),
        ], 200);
    }

    /**
     * Hapus Sasaran Balita
     *
     * <aside class="warning">Hak Akses: <b>Bidan</b></aside>
     *
     * Melakukan Soft Delete jika balita pindah, wafat, atau salah input fatal.
     * Hanya Bidan yang diizinkan menghapus.
     *
     * @urlParam id integer required ID balita.
     *
     * @response 200 { "success": true, "message": "Data Balita berhasil dihapus." }
     * @response 403 { "success": false, "message": "Akses ditolak. Hanya Bidan yang dapat menghapus data." }
     */
    public function destroy(\Illuminate\Http\Request $request, $id)
    {
        $balita = Balita::findOrFail($id);
        $this->checkPosyanduAccess($balita->posyandu_id);
        // Alasan wajib (sesudah cek akses agar 403 tidak tertutup 422). Alasan menentukan
        // pelaporan: data "dobel" tidak dihitung D/S & tidak diekspor; pindah/meninggal/lainnya
        // tetap dihitung untuk bulan-bulan saat masih aktif.
        $request->validate(['alasan_hapus' => 'required|in:pindah,meninggal,dobel,lainnya']);
        DB::transaction(function () use ($balita, $request) {
            $balita->forceFill(['alasan_hapus' => $request->input('alasan_hapus')])->save();
            $balita->delete(); // Spatie log akan otomatis mencatat aksi DELETE ini
        });

        return response()->json([
            'success' => true,
            'message' => 'Data balita berhasil dihapus dari sistem.',
        ], 200);
    }

    /**
     * Riwayat Tumbuh Kembang (Buku KIA Balita)
     *
     * <aside class="notice">
     * Hak Akses: <b>Read-Only</b>
     * <ul>
     * <li><b>Kader & Bidan:</b> Lokal (Hanya balita di wilayah tugasnya)</li>
     * <li><b>Nakes, Petugas Gizi, Kapus, Koordinator:</b> Global (Semua balita)</li>
     * </ul>
     * </aside>
     *
     * Menampilkan riwayat penimbangan, tindakan, dan edukasi balita spesifik.
     *
     * @urlParam id integer required ID balita.
     *
     * @response 200 { "success": true, "message": "Riwayat kunjungan balita berhasil dimuat.", "data": [] }
     */
    public function riwayat($id)
    {
        $balita = Balita::findOrFail($id);
        $this->checkPosyanduAccess($balita->posyandu_id, null, true);

        $balita = Balita::with(['kunjungans' => function ($query) {
            // Riwayat lengkap lintas posyandu (baca saja) untuk kesinambungan KMS setelah mutasi;
            // tiap kunjungan membawa nama posyandu tempat layanan (pemiliknya).
            $query->withoutGlobalScope('posyandu_tenant')
                ->orderBy('tgl_kunjungan', 'asc')
                ->with(['kaderPengukur:'.User::KOLOM_PUBLIK, 'nakesTindakan:'.User::KOLOM_PUBLIK, 'jadwalPosyandu' => fn ($j) => $j->withoutGlobalScope('posyandu_tenant')->select('id', 'posyandu_id', 'tanggal_sesi')->with('posyandu:id,nama_posyandu')]);
        }])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat kunjungan KMS berhasil dimuat.',
            'data' => $balita,
        ], 200);
    }
}
