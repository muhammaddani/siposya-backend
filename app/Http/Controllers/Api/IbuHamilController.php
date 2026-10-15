<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreIbuHamilRequest;
use App\Http\Requests\Api\TutupKehamilanRequest;
use App\Http\Requests\Api\UpdateIbuHamilRequest;
use App\Http\Resources\IbuHamilResource;
use App\Models\IbuHamil;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\IbuHamilService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @group 4. Kelola Sasaran
 *
 * Endpoint untuk melihat dan mengelola data dasar/identitas Ibu Hamil.
 */
class IbuHamilController extends Controller
{
    /** Usia kehamilan (hari sejak HPHT) mulai muncul peringatan "Perlu konfirmasi persalinan": 42 minggu. */
    private const HARI_KONFIRMASI_PERSALINAN = 294;

    protected $service;

    public function __construct(IbuHamilService $service)
    {
        $this->service = $service;
    }

    /**
     * Lihat Daftar Ibu Hamil
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan daftar ibu hamil yang terdaftar.
     *
     * @queryParam search string nullable Pencarian nama ibu, NIK, nama suami, atau NIK suami. Example: Siti
     * @queryParam posyandu_id integer nullable Filter berdasarkan ID Posyandu (berguna untuk Admin). Example: 1
     * @queryParam sort_by string nullable Urutkan berdasarkan kolom (nama_ibu, nik, nama_suami, kehamilan_ke, hpht, dll). Default: created_at. Example: nama_ibu
     * @queryParam sort_dir string nullable Arah urutan (asc/desc). Default: desc. Example: asc
     *
     * @response 200 { "success": true, "message": "Data sasaran ibu hamil berhasil dimuat.", "data": {} }
     */
    public function index(Request $request)
    {
        $bumils = $this->service->getPaginatedIbuHamil($request->all(), auth()->user(), 15);

        return response()->json([
            'success' => true,
            'message' => 'Daftar sasaran ibu hamil berhasil dimuat.',
            'data' => IbuHamilResource::collection($bumils)->response()->getData(true),
        ], 200);
    }

    /**
     * Tambah Sasaran Ibu Hamil
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * Mendaftarkan ibu hamil baru. Hanya Kader dan Bidan yang dapat mengakses.
     * Limitasi umur minimal 10 tahun.
     *
     * @response 201 { "success": true, "message": "Data Ibu Hamil berhasil didaftarkan.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function store(StoreIbuHamilRequest $request)
    {
        $data = $request->validated();
        $bumil = $this->service->storeIbuHamil($data, auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Data ibu hamil berhasil didaftarkan.',
            'data' => new IbuHamilResource($bumil),
        ], 201);
    }

    /**
     * Pulihkan & Mutasi Ibu Hamil (Restore)
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * Mengembalikan data ibu hamil yang sudah dihapus/pindah dan memasukkannya ke Posyandu baru.
     *
     * @bodyParam nik string required NIK 16 digit. Example: 1301020000000001
     * @bodyParam posyandu_id integer required ID Posyandu tujuan. Example: 2
     *
     * @response 200 { "success": true, "message": "Data ibu hamil berhasil diaktifkan kembali dan dipindahkan." }
     * @response 404 { "success": false, "message": "Data tidak ditemukan atau belum dihapus." }
     */
    public function restoreMutasi(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'nik' => 'required|string|digits:16',
            'posyandu_id' => 'required|exists:posyandus,id,deleted_at,NULL',
            // Isian form pendaftaran yang ikut disimpan (dulu dibuang diam-diam).
            'alamat_lengkap' => 'nullable|string',
            'no_telp' => 'nullable|string|max:20',
            'hpht_pendaftaran' => 'nullable|date',
        ]);

        $this->checkPosyanduAccess($request->posyandu_id);

        $bumil = IbuHamil::withoutGlobalScopes()->onlyTrashed()->where('nik', $request->nik)->firstOrFail();

        // HPHT diisi & ibu tidak punya kehamilan aktif: catat kehamilan barunya sekalian, dengan
        // aturan yang sama seperti "Hamil Baru".
        $dataKehamilan = null;
        if ($request->filled('hpht_pendaftaran') && ! $bumil->kehamilans()->where('status', 'aktif')->exists()) {
            $request->merge(['kehamilan_ke' => $request->input('kehamilan_ke') ?: ($bumil->kehamilans()->max('kehamilan_ke') ?? 0) + 1]);
            $dataKehamilan = $request->validate($this->aturanKehamilanBaru($bumil), $this->pesanKehamilanBaru($bumil));
        }

        try {
            DB::transaction(function () use ($bumil, $request, $dataKehamilan) {
                $bumil->forceFill(['alasan_hapus' => null]);
                $bumil->restore();
                $bumil->update(array_filter([
                    'posyandu_id' => $request->posyandu_id,
                    // Wilayah ikut posyandu tujuan.
                    'nagari_id' => Posyandu::whereKey($request->posyandu_id)->value('nagari_id'),
                    'alamat_lengkap' => $request->input('alamat_lengkap'),
                    'no_telp' => $request->input('no_telp'),
                    'updated_by' => auth()->id(),
                ], fn ($v) => $v !== null && $v !== ''));

                if ($dataKehamilan) {
                    $this->service->tambahKehamilan($bumil, $dataKehamilan, auth()->id());
                }
            });
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data ibu hamil berhasil diaktifkan kembali dan dipindahkan.',
            'data' => new IbuHamilResource($bumil),
        ], 200);
    }

    /**
     * Detail Ibu Hamil
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan detail satu ibu hamil.
     *
     * @urlParam id integer required ID Bumil.
     *
     * @response 200 { "success": true, "message": "Detail ibu hamil berhasil dimuat.", "data": {} }
     */
    public function show($id)
    {
        $flattened = $this->service->getIbuHamilById($id, auth()->user());

        // Note: Flattened is an array. We bypass Resource here because Resource expects Model/Object
        // and we want exact JSON match with old API which returns the flattened array.
        return response()->json([
            'success' => true,
            'data' => $flattened,
        ], 200);
    }

    /**
     * Revisi Identitas Ibu Hamil
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * Memperbarui data sasaran bumil (Menggunakan UpdateIbuHamilRequest).
     *
     * @urlParam id integer required ID asli bumil yang mau diedit.
     *
     * @response 200 { "success": true, "message": "Identitas ibu hamil berhasil diperbarui.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function update(UpdateIbuHamilRequest $request, $id)
    {
        $bumil = IbuHamil::findOrFail($id);
        $this->checkPosyanduAccess($bumil->posyandu_id);

        $validatedData = $request->validated();

        $bumil = $this->service->updateIbuHamil($bumil, $validatedData, auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Identitas ibu hamil berhasil diperbarui.',
            'data' => new IbuHamilResource($bumil),
        ], 200);
    }

    /**
     * Hapus Sasaran Ibu Hamil
     *
     * <aside class="warning">Hak Akses: <b>Bidan</b></aside>
     *
     * Melakukan Soft Delete jika bumil pindah atau wafat. Hanya Bidan.
     *
     * @urlParam id integer required ID ibu hamil.
     *
     * @response 200 { "success": true, "message": "Data ibu hamil berhasil dihapus dari sistem." }
     */
    public function destroy(Request $request, $id)
    {
        $bumil = IbuHamil::findOrFail($id);
        $this->checkPosyanduAccess($bumil->posyandu_id);
        // Alasan wajib (sesudah cek akses agar 403 tidak tertutup 422). Alasan menentukan
        // pelaporan: data "dobel" tidak dihitung D/S & tidak diekspor.
        $request->validate(['alasan_hapus' => 'required|in:pindah,meninggal,dobel,lainnya']);
        DB::transaction(function () use ($bumil, $request) {
            $bumil->forceFill(['alasan_hapus' => $request->input('alasan_hapus')])->save();
            $bumil->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Data ibu hamil berhasil dihapus dari sistem.',
        ], 200);
    }

    /**
     * Riwayat Pemeriksaan Kehamilan (Buku KIA)
     *
     * <aside class="notice">
     * Hak Akses: <b>Read-Only</b>
     * <ul>
     * <li><b>Kader & Bidan:</b> Lokal (Hanya ibu hamil di wilayah tugasnya)</li>
     * <li><b>Nakes, Petugas Gizi, Kapus, Koordinator:</b> Global (Semua ibu hamil)</li>
     * </ul>
     * </aside>
     *
     * Menampilkan riwayat ANC bulanan.
     *
     * @urlParam id integer required ID ibu hamil.
     *
     * @response 200 { "success": true, "message": "Riwayat kunjungan ibu hamil berhasil dimuat.", "data": [] }
     */
    public function riwayat($id)
    {
        $bumil = IbuHamil::findOrFail($id);
        $this->checkPosyanduAccess($bumil->posyandu_id, null, true);

        $bumil = IbuHamil::with(['kehamilans' => function ($query) {
            $query->orderBy('kehamilan_ke', 'desc')
                // Riwayat lengkap lintas posyandu (baca saja); tiap kunjungan membawa nama posyandunya.
                ->with(['kunjungans' => function ($q) {
                    $q->withoutGlobalScope('posyandu_tenant')
                        ->orderBy('tanggal_anc', 'asc')
                        ->with(['kaderPengukur:'.User::KOLOM_PUBLIK, 'nakesTindakan:'.User::KOLOM_PUBLIK, 'jadwalPosyandu' => fn ($j) => $j->withoutGlobalScope('posyandu_tenant')->select('id', 'posyandu_id', 'tanggal_sesi')->with('posyandu:id,nama_posyandu')]);
                }, 'kunjunganNifas' => function ($q) {
                    $q->withoutGlobalScope('posyandu_tenant')
                        ->orderBy('tanggal_kunjungan', 'asc')
                        ->with(['kaderPengukur:'.User::KOLOM_PUBLIK, 'nakesTindakan:'.User::KOLOM_PUBLIK, 'jadwalPosyandu' => fn ($j) => $j->withoutGlobalScope('posyandu_tenant')->select('id', 'posyandu_id', 'tanggal_sesi')->with('posyandu:id,nama_posyandu')]);
                }]);
        }])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat kunjungan ANC berhasil dimuat.',
            // Not using Resource here for Deeply Nested relation because we want exact old structure
            'data' => $bumil,
        ], 200);
    }

    /**
     * Tambah Kehamilan Baru
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * @urlParam id integer required ID ibu hamil.
     *
     * @bodyParam kehamilan_ke integer required Kehamilan ke berapa (harus lebih besar dari riwayat sebelumnya). Example: 2
     * @bodyParam jarak_tahun integer nullable Jarak kehamilan sebelumnya dalam tahun. Example: 2
     * @bodyParam jarak_bulan integer nullable Jarak kehamilan sebelumnya dalam bulan (0-11). Example: 3
     * @bodyParam berat_badan_sebelum_hamil numeric nullable Berat badan sebelum hamil (KG). Example: 55.5
     * @bodyParam tinggi_sebelum_hamil numeric nullable Tinggi badan sebelum hamil (CM). Example: 160.0
     * @bodyParam lila_baseline numeric nullable Lingkar Lengan Atas (LiLA) baseline (CM). Example: 24.5
     * @bodyParam hpht_pendaftaran date required Hari Pertama Haid Terakhir. Example: 2024-01-01
     * @bodyParam kepemilikan_buku_kia integer required Status kepemilikan buku KIA (1 = Ya, 0 = Tidak). Example: 1
     *
     * @response 201 { "success": true, "message": "Episode kehamilan baru berhasil ditambahkan.", "data": {} }
     * @response 422 { "success": false, "message": "Validasi gagal." }
     */
    public function tambahKehamilan(Request $request, $id)
    {
        $bumil = IbuHamil::findOrFail($id);
        $this->checkPosyanduAccess($bumil->posyandu_id);

        $validatedData = $request->validate($this->aturanKehamilanBaru($bumil), $this->pesanKehamilanBaru($bumil));

        try {
            $kehamilanBaru = $this->service->tambahKehamilan($bumil, $validatedData, auth()->id());

            return response()->json([
                'success' => true,
                'message' => 'Episode kehamilan baru berhasil ditambahkan.',
                // Kehamilan object, old code didn't use resource, returning directly.
                'data' => $kehamilanBaru,
            ], 201);
        } catch (\Exception $e) {
            // Exception bisnis tetap 422 dengan pesannya; QueryException diteruskan ke handler
            // global (500 tanpa teks SQL), bukan dikirim mentah sebagai pesan 422.
            return $this->errorResponse($e);
        }
    }

    /**
     * Tutup Kehamilan
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * Mengakhiri status kehamilan aktif secara manual (selesai/keguguran).
     *
     * @urlParam id integer required ID ibu hamil.
     *
     * @response 200 { "success": true, "message": "Status kehamilan berhasil diperbarui.", "data": {} }
     * @response 422 { "success": false, "message": "Ibu ini tidak memiliki status kehamilan aktif yang dapat ditutup." }
     */
    public function tutupKehamilan(TutupKehamilanRequest $request, $id)
    {
        $bumil = IbuHamil::findOrFail($id);
        $this->checkPosyanduAccess($bumil->posyandu_id);

        $validatedData = $request->validated();

        try {
            $bumil = $this->service->tutupKehamilan($bumil, $validatedData, auth()->id());

            return response()->json([
                'success' => true,
                'message' => 'Status kehamilan berhasil diperbarui menjadi '.$validatedData['status'].'.',
                'data' => new IbuHamilResource($bumil),
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Daftar Kehamilan Lewat Bulan (Overdue)
     *
     * <aside class="notice">Hak Akses: <b>Bidan</b></aside>
     *
     * Daftar ibu hamil yang perlu konfirmasi persalinan (peringatan di dasbor).
     * Kriteria: kehamilan aktif dengan usia >= 294 hari (HPHT + 42 minggu) dan belum
     * ditutup otomatis oleh safety net 12 bulan (lihat SasaranGraduationService).
     * Dihitung dalam hari karena panjang bulan kalender tidak seragam.
     *
     * @response 200 { "success": true, "message": "Berhasil memuat daftar peringatan kehamilan overdue.", "data": [] }
     */
    public function getOverdue()
    {
        $user = auth()->user();

        $posyanduIds = [];
        if ($user && !$user->isGlobalRole()) {
            $posyanduIds = $user->posyandus->pluck('id')->toArray();
        }

        $batasBawah = Carbon::now()->subMonths(12)->startOfDay(); // sama dengan batas penutupan otomatis
        $batasAtas = Carbon::today()->subDays(self::HARI_KONFIRMASI_PERSALINAN);

        $query = IbuHamil::whereHas('kehamilans', function ($q) use ($batasBawah, $batasAtas) {
            $q->where('status', 'aktif')
                ->whereBetween('hpht', [$batasBawah, $batasAtas]);
        });

        if (! empty($posyanduIds)) {
            $query->whereIn('posyandu_id', $posyanduIds);
        }

        $overdueBumils = $query->with(['kehamilans' => function ($q) {
            $q->where('status', 'aktif');
        }, 'posyandu'])->get();

        return response()->json([
            'success' => true,
            'data' => IbuHamilResource::collection($overdueBumils),
        ], 200);
    }

    /**
     * Aturan kehamilan baru (Hamil Baru & pemulihan mutasi). HPHT dibatasi sama dengan pendaftaran
     * (maksimal 11 bulan lalu) dan harus sesudah kehamilan sebelumnya berakhir. Dulu tanpa batas
     * bawah: HPHT salah ketik 2 tahun lalu membuat kehamilan yang langsung ditutup sistem dan ikut
     * S bumil surut ~12 bulan, atau tumpang-tindih dengan kehamilan sebelumnya.
     */
    private function aturanKehamilanBaru(IbuHamil $bumil): array
    {
        $maxKehamilan = $bumil->kehamilans()->max('kehamilan_ke') ?? 0;
        $selesaiTerakhir = $bumil->kehamilans()->whereNotNull('tanggal_selesai')->max('tanggal_selesai');

        return [
            'kehamilan_ke' => ['required', 'integer', 'min:'.($maxKehamilan + 1)],
            'jarak_tahun' => ['nullable', 'integer', 'min:0'],
            'jarak_bulan' => ['nullable', 'integer', 'min:0', 'max:11'],
            'berat_badan_sebelum_hamil' => ['nullable', 'numeric', 'min:30.0', 'max:150.0'],
            // TB disimpan di identitas ibu (ibu_hamils.tinggi_badan), sama seperti saat pendaftaran.
            'tinggi_badan' => ['nullable', 'numeric', 'min:100.0', 'max:200.0'],
            'lila_baseline' => ['nullable', 'numeric', 'min:15.0', 'max:50.0'],
            'hpht_pendaftaran' => array_values(array_filter([
                'required', 'date', 'before_or_equal:today', 'after_or_equal:-11 months',
                $selesaiTerakhir ? 'after:'.\Carbon\Carbon::parse($selesaiTerakhir)->toDateString() : null,
            ])),
            'kepemilikan_buku_kia' => 'required|integer',
        ];
    }

    private function pesanKehamilanBaru(IbuHamil $bumil): array
    {
        $maxKehamilan = $bumil->kehamilans()->max('kehamilan_ke') ?? 0;

        return [
            'kehamilan_ke.min' => 'Kehamilan ke- harus lebih besar dari riwayat sebelumnya ('.$maxKehamilan.').',
            'hpht_pendaftaran.after_or_equal' => 'HPHT paling lama 11 bulan yang lalu.',
            'hpht_pendaftaran.after' => 'HPHT harus sesudah tanggal berakhirnya kehamilan sebelumnya.',
        ];
    }
}
