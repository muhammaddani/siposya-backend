<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KunjunganNifasResource;
use App\Models\IbuHamil;
use App\Models\KunjunganNifas;
use App\Services\KunjunganNifasService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * @group 6. Pelayanan & Kunjungan
 *
 * Endpoint utama operasional Posyandu untuk Ibu Nifas (PNC).
 * Menerapkan "Strict Separation of Duties" secara ketat:
 * - Langkah 1, 2, 3, 5: Wewenang utama Kader Posyandu.
 * - Langkah 4: Wewenang MUTLAK Bidan / Nakes.
 */
class KunjunganNifasController extends Controller
{
    protected $service;

    public function __construct(KunjunganNifasService $service)
    {
        $this->service = $service;
    }


    // ==========================================
    // 🟢 LAPIS 1: READ-ONLY (Semua Role)
    // ==========================================

    /**
     * Detail Kunjungan Nifas
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan riwayat detail pemeriksaan nifas pada satu kunjungan spesifik.
     *
     * @response 200 { "success": true, "data": {} }
     */
    public function show($id)
    {
        $kunjungan = $this->service->getKunjunganById($id, auth()->user());

        return response()->json([
            'success' => true,
            'data' => new KunjunganNifasResource($kunjungan),
        ], 200);
    }

    // ==========================================
    // 🟠 LAPIS 2: OPERASIONAL MEDIS (Kader/Nakes/Bidan)
    // ==========================================

    /**
     * Langkah 1: Pendaftaran (Check-in)
     *
     * <aside class="notice">Hak Akses: <b>Kader</b></aside>
     *
     * Kader mendaftarkan ibu nifas ke dalam antrean Posyandu (membuat record baru).
     * Secara otomatis mengatur status pasien menjadi "antri_meja_2" (masuk Langkah 2).
     *
     * <aside class="warning">Akses Khusus Kader: Endpoint ini HANYA dapat dipanggil oleh Kader Posyandu.</aside>
     *
     * @bodyParam id string required ID Ibu Hamil (yang sudah melahirkan). Example: 1
     *
     * @response 201 { "success": true, "message": "Kehadiran ibu nifas berhasil dicatat.", "data": {} }
     * @response 422 {
     *   "success": false,
     *   "message": "Ibu ini belum memiliki catatan persalinan."
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Masa Nifas ibu ini (42 hari pasca-salin) telah terlewati."
     * }
     */
    public function checkIn(Request $request)
    {


        $request->validate(['id' => 'required|exists:ibu_hamils,id']);

        $bumil = IbuHamil::findOrFail($request->id);

        $this->checkPosyanduAccess($bumil->posyandu_id);

        try {
            $kunjungan = $this->service->checkIn($bumil, auth()->id());

            return response()->json([
                'success' => true,
                'message' => 'Kehadiran ibu nifas berhasil dicatat.',
                'data' => new KunjunganNifasResource($kunjungan),
            ], 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Langkah 2: Pengukuran Antropometri
     *
     * <aside class="notice">
     * Hak Akses Berdasarkan Kondisi:
     * <ul>
     * <li><b>Posyandu Aktif (Hari H):</b> Kader</li>
     * <li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
     * <li><b>Revisi Historis (Data Lama):</b> Bidan</li>
     * </ul>
     * </aside>
     *
     * Kader mencatat tanda vital (Berat Badan, Tinggi Badan, Lingkar Lengan Atas, Suhu).
     *
     * @bodyParam berat_badan numeric required Berat Badan (KG). Example: 60.5
     * @bodyParam lila numeric required Lingkar Lengan Atas (CM). Example: 26.5
     *
     * @response 200 { "success": true, "message": "Pengukuran disimpan.", "data": {} }
     */
    public function ukur(Request $request, $id)
    {
        $kunjungan = KunjunganNifas::with('kehamilan.ibu')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        $validatedData = $request->validate([
            'berat_badan' => 'required|numeric|min:30|max:150',
            'lila' => 'required|numeric|min:15|max:50',
        ]);

        try {
            $result = $this->service->ukur($kunjungan, $validatedData, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganNifasResource($result['data']),
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Langkah 3: Pencatatan Buku KIA / KMS
     *
     * <aside class="notice">
     * Hak Akses Berdasarkan Kondisi:
     * <ul>
     * <li><b>Posyandu Aktif (Hari H):</b> Kader</li>
     * <li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
     * <li><b>Revisi Historis (Data Lama):</b> Bidan</li>
     * </ul>
     * </aside>
     *
     * Kader mencatat kepemilikan buku KIA atau pengisian KMS/Grafik.
     *
     * @response 200 { "success": true, "message": "Pencatatan disimpan.", "data": {} }
     * @response 422 { "success": false, "message": "Akses ditolak. Pasien belum melewati Langkah 2 atau tidak sedang dalam antrean Langkah 3." }
     */
    public function catat(Request $request, $id)
    {
        $kunjungan = KunjunganNifas::with('kehamilan.ibu')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        try {
            $result = $this->service->catat($kunjungan, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganNifasResource($result['data']),
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Langkah 4: Pelayanan Kesehatan (Tindakan Medis)
     *
     * <aside class="notice">
     * Hak Akses Berdasarkan Kondisi:
     * <ul>
     * <li><b>Posyandu Aktif (Hari H):</b> Bidan, Nakes</li>
     * <li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
     * <li><b>Revisi Historis (Data Lama):</b> Bidan</li>
     * </ul>
     * </aside>
     *
     * Bidan/Nakes memberikan pelayanan kesehatan nifas (Vit A, Kapsul Darah, Pemeriksaan KF).
     * <aside class="warning">Kader dilarang keras mengakses endpoint ini saat Posyandu berlangsung. HANYA Nakes/Bidan.</aside>
     *
     * @bodyParam tekanan_darah string required Tekanan darah (Sistolik/Diastolik). Example: 120/80
     * @bodyParam pemberian_vit_a boolean required Diberikan Kapsul Vitamin A? (1=Ya, 0=Tidak). Example: 1
     * @bodyParam menyusui boolean required Ibu menyusui secara aktif? (1=Ya, 0=Tidak). Example: 1
     * @bodyParam kb_pasca_persalinan string required Metode KB yang digunakan pasca persalinan. Example: IUD
     *
     * @response 200 { "success": true, "message": "Tindakan medis disimpan.", "data": {} }
     * @response 422 { "success": false, "message": "Akses ditolak. Pasien belum melewati Langkah 3." }
     */
    public function tindakan(Request $request, $id)
    {
        $kunjungan = KunjunganNifas::with('kehamilan.ibu')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        $validatedData = $request->validate([
            'tekanan_darah' => ['required', 'string', 'regex:/^\d{2,3}\/\d{2,3}$/'], // sistolik/diastolik, mis. 120/80 (kode e-PPGBM dari sistolik)
            'pemberian_vit_a' => 'required|boolean',
        ]);

        try {
            $result = $this->service->tindakan($kunjungan, $validatedData, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganNifasResource($result['data']),
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Langkah 5: Edukasi & Penyuluhan
     *
     * <aside class="notice">
     * Hak Akses Berdasarkan Kondisi:
     * <ul>
     * <li><b>Posyandu Aktif (Hari H):</b> Kader</li>
     * <li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
     * <li><b>Revisi Historis (Data Lama):</b> Bidan</li>
     * </ul>
     * </aside>
     *
     * Kader/Nakes memberikan konseling, menyimpulkan status kunjungan (Selesai).
     *
     * @bodyParam edukasi string required Topik atau materi edukasi yang diberikan. Example: Pentingnya ASI Eksklusif dan KB Pasca Salin
     *
     * @response 200 { "success": true, "message": "Edukasi disimpan dan kunjungan selesai.", "data": {} }
     * @response 422 { "success": false, "message": "Akses ditolak. Pasien belum melewati Langkah 4." }
     */
    public function edukasi(Request $request, $id)
    {
        $kunjungan = KunjunganNifas::with('kehamilan.ibu')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        $validatedData = $request->validate([
            'edukasi' => 'required|string|max:1000',
            'menyusui' => 'required|boolean',
            'kb_pasca_persalinan' => 'nullable|string|max:100',
        ]);

        try {
            $result = $this->service->edukasi($kunjungan, $validatedData, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganNifasResource($result['data']),
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Memulai Kunjungan Rumah / Sweeping
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Nakes, Kader</b></aside>
     *
     * Saat kader/bidan/nakes menekan tombol "Kunjungan Rumah" pada antrean belum hadir (mangkir).
     * Mengubah mode pelayanan menjadi kunjungan rumah.
     *
     * @urlParam id integer required ID Kunjungan. Example: 1
     *
     * @response 200 { "success": true, "message": "Kunjungan rumah / sweeping dimulai.", "data": {} }
     * @response 422 { "success": false, "message": "Data ini bukan mangkir. Tidak bisa dilakukan sweeping." }
     */
    public function mulaiSweeping(Request $request, $id)
    {


        $kunjungan = KunjunganNifas::with('kehamilan.ibu')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        if ($kunjungan->status_pelayanan !== 'mangkir') {
            return response()->json([
                'success' => false,
                'message' => 'Data ini bukan mangkir. Tidak bisa dilakukan sweeping.',
            ], 422);
        }

        if ($alasan = $kunjungan->alasanTidakBisaSweeping()) {
            return response()->json(['success' => false, 'message' => $alasan], 422);
        }

        $status = 'antri_meja_2';
        if (! is_null($kunjungan->nakes_tindakan_id) || ! is_null($kunjungan->kader_penyuluh_id)) {
            $status = 'antri_meja_5';
        } elseif (! is_null($kunjungan->kader_pencatat_id)) {
            $status = 'antri_meja_4';
        } elseif (! is_null($kunjungan->kader_pengukur_id)) {
            $status = 'antri_meja_3';
        }

        $updateData = [
            'jenis_kunjungan' => 'kunjungan_rumah',
            'status_pelayanan' => $status,
        ];

        if (empty($kunjungan->kader_pengukur_id)) {
            $updateData['tanggal_kunjungan'] = Carbon::today();
        }

        $kunjungan->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Kunjungan rumah / sweeping dimulai.',
            'data' => new KunjunganNifasResource($kunjungan),
        ]);
    }

    // ==========================================
    // 🔴 LAPIS 4: MANAJEMEN DESTRUKTIF
    // ==========================================

    /**
     * Membatalkan Pendaftaran Kunjungan (Hapus Check-in)
     *
     * <aside class="warning">Hak Akses: <b>Kader</b></aside>
     *
     * Membatalkan kunjungan jika ada kesalahan input. Hanya bisa dilakukan jika status masih antri_meja_2.
     *
     * @urlParam id integer required ID Kunjungan. Example: 1
     *
     * @response 200 { "success": true, "message": "Pendaftaran kunjungan berhasil dibatalkan." }
     * @response 422 { "success": false, "message": "Tidak dapat membatalkan kunjungan karena pelayanan sudah berjalan di Langkah 3, 4, atau 5." }
     */
    public function destroy($id)
    {


        $kunjungan = KunjunganNifas::with('kehamilan.ibu')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        if ($alasan = $kunjungan->alasanTidakBisaDibatalkan()) {
            return response()->json([
                'success' => false,
                'message' => $alasan,
            ], 422);
        }

        $kunjungan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran kunjungan berhasil dibatalkan.',
        ]);
    }
}
