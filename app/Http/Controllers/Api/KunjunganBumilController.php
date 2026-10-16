<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KunjunganBumilResource;
use App\Models\IbuHamil;
use App\Models\KunjunganBumil;
use App\Services\KunjunganBumilService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * @group 6. Pelayanan & Kunjungan
 *
 * Endpoint utama operasional Posyandu untuk Ibu Hamil (ANC).
 * Menerapkan "Strict Separation of Duties" secara ketat:
 * - Langkah 1, 2, 3, 5: Wewenang utama Kader Posyandu.
 * - Langkah 4: Wewenang MUTLAK Bidan / Nakes.
 */
class KunjunganBumilController extends Controller
{
    protected $service;

    public function __construct(KunjunganBumilService $service)
    {
        $this->service = $service;
    }

    // ==========================================
    // 🟢 LAPIS 1: READ-ONLY (Semua Role)
    // ==========================================



    /**
     * Detail Kunjungan Ibu Hamil (ANC)
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Melihat detail satu pemeriksaan ANC.
     *
     * @urlParam id integer required ID Kunjungan. Example: 1
     *
     * @response 200 { "success": true, "data": {} }
     */
    public function show($id)
    {
        $kunjungan = $this->service->getKunjunganById($id, auth()->user());

        return response()->json([
            'success' => true,
            'data' => new KunjunganBumilResource($kunjungan),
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
     * Membuat sesi kunjungan ANC baru untuk ibu hamil pada hari ini.
     *
     * <aside class="warning">Akses Khusus Kader: Endpoint ini HANYA dapat dipanggil oleh Kader Posyandu.</aside>
     *
     * @bodyParam id integer required ID Ibu Hamil. Example: 1
     *
     * @response 201 { "success": true, "message": "Kehadiran ibu hamil berhasil dicatat.", "data": {} }
     * @response 422 { "success": false, "message": "Ibu hamil ini sudah tercatat hadir di sesi ini." }
     */
    public function checkIn(Request $request)
    {


        $request->validate(['id' => 'required|exists:ibu_hamils,id']);

        $bumil = IbuHamil::with('kehamilanAktif')->findOrFail($request->id);
        $this->checkPosyanduAccess($bumil->posyandu_id);

        try {
            $result = $this->service->checkInBumil($bumil, auth()->id());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBumilResource($result['data']),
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
     * Mengisi data (Berat Badan, Tinggi Badan, LiLA).
     *
     * @urlParam id string required UUID dari kunjungan ANC.
     *
     * @bodyParam berat numeric required BB dalam kg.
     * @bodyParam tinggi numeric required TB dalam cm.
     * @bodyParam lila numeric required Lingkar Lengan Atas.
     *
     * @response 200 { "success": true, "message": "Pengukuran disimpan.", "data": {} }
     * @response 422 { "success": false, "message": "Input tidak valid." }
     */
    public function ukur(Request $request, $id)
    {
        $request->validate([
            'berat' => 'required|numeric|min:30.0|max:150.0',
            'tinggi' => 'required|numeric|min:100.0|max:200.0',
            'lila' => 'required|numeric|min:15.0|max:50.0',
        ]);

        $kunjungan = KunjunganBumil::with(['ibuHamil', 'jadwalPosyandu'])->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        try {
            $result = $this->service->ukurBumil($kunjungan, $request->all(), auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBumilResource($result['data']),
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
     * @urlParam id string required UUID dari kunjungan ANC.
     *
     * @response 200 { "success": true, "message": "Pencatatan selesai.", "data": {} }
     */
    public function catat(Request $request, $id)
    {
        $kunjungan = KunjunganBumil::with(['ibuHamil', 'jadwalPosyandu'])->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        try {
            $result = $this->service->catatBukuKia($kunjungan, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBumilResource($result['data']),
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
     * <aside class="warning">Kader dilarang keras mengakses endpoint ini saat Posyandu berlangsung. HANYA Nakes/Bidan.</aside>
     *
     * @urlParam id string required UUID kunjungan.
     *
     * @bodyParam tekanan_darah string required Tekanan darah. Example: 120/80
     * @bodyParam ttd_diterima integer required Jumlah TTD. Example: 30
     * @bodyParam rujuk boolean Rujuk ke fasilitas kesehatan? Example: 0
     *
     * @response 200 { "success": true, "message": "Tindakan medis tersimpan.", "data": {} }
     * @response 422 { "success": false, "message": "Validasi antrean gagal." }
     */
    public function tindakan(Request $request, $id)
    {
        $validatedData = $request->validate([
            'tekanan_darah' => ['required', 'string', 'regex:/^\d{2,3}\/\d{2,3}$/'], // sistolik/diastolik, mis. 120/80 (kode e-PPGBM dari sistolik)
            'ttd_diterima' => 'required|integer|min:0|max:90',
            'rujuk' => 'boolean',
        ]);

        $kunjungan = KunjunganBumil::with(['ibuHamil', 'jadwalPosyandu'])->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        try {
            $result = $this->service->tindakanMedis($kunjungan, $validatedData, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBumilResource($result['data']),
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
     * @urlParam id string required UUID kunjungan.
     *
     * @bodyParam edukasi boolean Diberikan edukasi? (1=Ya, 0=Tidak). Example: 1
     * @bodyParam mt_bumil_kek boolean Mendapat makanan tambahan (MT) karena KEK? (1=Ya, 0=Tidak). Example: 0
     * @bodyParam mengikuti_kelas_ibu_hamil boolean Mengikuti kelas ibu hamil? (1=Ya, 0=Tidak). Example: 1
     * @bodyParam mbg boolean Mendapat PMT pemulihan/makanan bergizi gratis? (1=Ya, 0=Tidak). Example: 0
     *
     * @response 200 { "success": true, "message": "Edukasi disimpan.", "data": {} }
     * @response 422 { "success": false, "message": "Validasi antrean gagal." }
     */
    public function edukasi(Request $request, $id)
    {
        $validatedData = $request->validate([
            // Checkbox yang selalu tampil wajib dikirim (false = tidak diberikan), agar status tidak maju
            // dengan isian kosong (null = tidak diisi). Checkbox bersyarat umur/kondisi tetap opsional,
            // karena FE tidak mengirimnya saat dinonaktifkan.
            'edukasi' => 'required|boolean',
            'mt_bumil_kek' => 'nullable|boolean', // hanya bila KEK
            'mengikuti_kelas_ibu_hamil' => 'required|boolean',
            'mbg' => 'required|boolean',
        ]);

        $kunjungan = KunjunganBumil::with(['ibuHamil', 'jadwalPosyandu'])->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        try {
            $result = $this->service->edukasiBumil($kunjungan, $validatedData, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBumilResource($result['data']),
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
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


        $kunjungan = KunjunganBumil::with('ibuHamil')->findOrFail($id);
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


        $kunjungan = KunjunganBumil::with('ibuHamil')->findOrFail($id);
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
            $updateData['tanggal_anc'] = Carbon::today();
        }

        $kunjungan->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Kunjungan rumah / sweeping dimulai.',
            'data' => new KunjunganBumilResource($kunjungan),
        ]);
    }
}
