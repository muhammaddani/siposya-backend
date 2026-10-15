<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KunjunganBalitaResource;
use App\Models\Balita;
use App\Models\KunjunganBalita;
use App\Services\KunjunganBalitaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * @group 6. Pelayanan & Kunjungan
 *
 * Endpoint utama operasional Posyandu untuk Balita.
 * Menerapkan "Strict Separation of Duties" secara ketat:
 * - Langkah 1, 2, 3, 5: Wewenang utama Kader Posyandu.
 * - Langkah 4: Wewenang MUTLAK Bidan / Nakes.
 */
class KunjunganBalitaController extends Controller
{
    protected $service;

    public function __construct(KunjunganBalitaService $service)
    {
        $this->service = $service;
    }


    // ==========================================
    // 🟢 LAPIS 1: READ-ONLY (Semua Role)
    // ==========================================

    /**
     * Detail Kunjungan Balita
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Melihat detail satu data kunjungan.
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
            'data' => new KunjunganBalitaResource($kunjungan),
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
     * Membuat sesi kunjungan baru untuk balita pada hari ini.
     * Secara otomatis mengatur status pasien menjadi "antri_meja_2" (masuk Langkah 2).
     *
     * <aside class="warning">Akses Khusus Kader: Endpoint ini HANYA dapat dipanggil oleh Kader Posyandu.</aside>
     *
     * @bodyParam id integer required ID Balita terdaftar. Example: 1
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Check-in berhasil.",
     *   "data": {
     *     "id": 1,
     *     "status_pelayanan": "antri_meja_2",
     *     "tgl_kunjungan": "2026-06-09"
     *   }
     * }
     * @response 422 { "success": false, "message": "Balita ini sudah melakukan check-in hari ini." }
     */
    public function checkIn(Request $request)
    {


        $request->validate(['id' => 'required|exists:balitas,id']);

        $balita = Balita::findOrFail($request->id);
        $this->checkPosyanduAccess($balita->posyandu_id);

        try {
            $result = $this->service->checkInBalita($balita, auth()->id());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBalitaResource($result['data']),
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
     * Mengisi data antropometri (Berat Badan, Tinggi Badan, LiLA, LiKa).
     * Jika Kader memanggil, data hanya bisa diubah di hari H. Jika Bidan memanggil, bisa revisi data masa lalu.
     *
     * @urlParam id integer required ID Kunjungan. Example: 1
     *
     * @bodyParam berat numeric required BB dalam kg. Example: 12.5
     * @bodyParam tinggi numeric required TB dalam cm. Example: 85.0
     * @bodyParam lila numeric nullable Lingkar Lengan Atas. Example: 15.5
     * @bodyParam lingkar_kepala numeric nullable Lingkar Kepala. Example: 45.0
     * @bodyParam cara_ukur string required Pilihan "berdiri" atau "terlentang". Example: berdiri
     * @bodyParam pitting_edema integer nullable Indikator edema. Example: 1
     *
     * @response 200 { "success": true, "message": "Pengukuran berhasil disimpan.", "data": {} }
     * @response 422 { "success": false, "message": "Input tidak valid." }
     */
    public function ukur(Request $request, $id)
    {
        $request->validate([
            'berat' => 'required|numeric|min:0.5|max:35.0',
            'tinggi' => 'required|numeric|min:30.0|max:130.0',
            'lila' => 'nullable|numeric|min:5.0|max:30.0',
            'lingkar_kepala' => 'nullable|numeric|min:20.0|max:65.0',
            'cara_ukur' => 'required|in:berdiri,terlentang',
            'pitting_edema' => 'nullable|integer|in:1,2,3,4',
        ]);

        $kunjungan = KunjunganBalita::with('balita')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());
        $this->tolakIsianDiLuarUmur($kunjungan, $request->only('lila'), [
            'lila' => [6, null, 'LiLA hanya diukur untuk balita usia 6 bulan ke atas'],
        ]);

        try {
            $result = $this->service->ukurBalita($kunjungan, $request->all(), auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBalitaResource($result['data']),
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
     * @urlParam id integer required ID kunjungan. Example: 1
     *
     * @response 200 { "success": true, "message": "Pencatatan selesai.", "data": {} }
     * @response 422 { "success": false, "message": "Validasi antrean gagal." }
     */
    public function catat(Request $request, $id)
    {
        $kunjungan = KunjunganBalita::with('balita')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());

        try {
            $result = $this->service->catatKia($kunjungan, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBalitaResource($result['data']),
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
     * Mencatat tindakan medis atau konseling oleh Nakes/Bidan.
     * <aside class="warning">Kader dilarang keras mengakses endpoint ini saat Posyandu berlangsung. HANYA Nakes/Bidan.</aside>
     *
     * @urlParam id integer required ID kunjungan. Example: 1
     *
     * @bodyParam vit_a boolean Status pemberian vitamin A. Example: 1
     * @bodyParam imunisasi boolean Status pemberian imunisasi. Example: 1
     * @bodyParam detail_imunisasi string nullable Detail imunisasi yang diberikan. Example: Campak
     * @bodyParam checklist_perkembangan_lengkap boolean Status kelengkapan ceklis perkembangan. Example: 0
     * @bodyParam obat_cacing boolean Status pemberian obat cacing. Example: 0
     * @bodyParam rujuk boolean Status rujukan balita. Example: 0
     * @bodyParam catatan_kesehatan string nullable Catatan klinis kesehatan balita. Example: Sehat
     *
     * @response 200 { "success": true, "message": "Tindakan medis tersimpan.", "data": {} }
     * @response 422 { "success": false, "message": "Validasi antrean gagal." }
     */
    public function tindakan(Request $request, $id)
    {
        $validatedData = $request->validate([
            // Checkbox yang selalu tampil wajib dikirim (false = tidak diberikan), agar status tidak maju
            // dengan isian kosong (null = tidak diisi). Checkbox bersyarat umur/kondisi tetap opsional,
            // karena FE tidak mengirimnya saat dinonaktifkan.
            'vit_a' => 'nullable|boolean',          // umur >= 6 bulan
            'imunisasi' => 'required|boolean',
            'detail_imunisasi' => 'nullable|string|max:255',
            'checklist_perkembangan_lengkap' => 'required|boolean',
            'obat_cacing' => 'nullable|boolean',    // umur >= 13 bulan
            'rujuk' => 'required|boolean',
            'catatan_kesehatan' => 'nullable|string',
        ]);

        $kunjungan = KunjunganBalita::with('balita')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());
        $this->tolakIsianDiLuarUmur($kunjungan, $validatedData, [
            'vit_a' => [6, null, 'Vitamin A hanya untuk balita usia 6 bulan ke atas'],
            'obat_cacing' => [13, null, 'Obat cacing hanya untuk balita usia 13 bulan ke atas'],
        ]);

        try {
            $result = $this->service->tindakanMedis($kunjungan, $validatedData, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBalitaResource($result['data']),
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
     * @urlParam id integer required ID kunjungan. Example: 1
     *
     * @bodyParam asi_eksklusif boolean Memberikan ASI eksklusif. Example: 1
     * @bodyParam mt_pangan_lokal boolean Memberikan makanan tambahan pangan lokal. Example: 0
     * @bodyParam mpasi_mbs_prohe_sesuai boolean MPASI dan protein hewani sesuai. Example: 1
     * @bodyParam mbg boolean Makan bergizi gratis. Example: 0
     * @bodyParam kelas_ibu_balita boolean Mengikuti kelas ibu balita. Example: 1
     * @bodyParam edukasi boolean Edukasi yang diberikan Kader. Example: 1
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
            'asi_eksklusif' => 'nullable|boolean',          // umur <= 24 bulan
            'mt_pangan_lokal' => 'required|boolean',
            'mpasi_mbs_prohe_sesuai' => 'nullable|boolean', // umur >= 6 bulan
            'mbg' => 'required|boolean',
            'kelas_ibu_balita' => 'required|boolean',
            'edukasi' => 'required|boolean',
        ]);

        $kunjungan = KunjunganBalita::with('balita')->findOrFail($id);
        $this->checkPosyanduAccess($kunjungan->posyanduPemilikId());
        $this->tolakIsianDiLuarUmur($kunjungan, $validatedData, [
            'asi_eksklusif' => [null, 24, 'ASI hanya dicatat untuk balita usia sampai 24 bulan'],
            'mpasi_mbs_prohe_sesuai' => [6, null, 'MPASI hanya untuk balita usia 6 bulan ke atas'],
        ]);

        try {
            $result = $this->service->edukasi($kunjungan, $validatedData, auth()->user());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => new KunjunganBalitaResource($result['data']),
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


        $kunjungan = KunjunganBalita::with('balita')->findOrFail($id);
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
            $updateData['tgl_kunjungan'] = Carbon::today();
        }

        $kunjungan->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Kunjungan rumah / sweeping dimulai.',
            'data' => new KunjunganBalitaResource($kunjungan),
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


        $kunjungan = KunjunganBalita::with('balita')->findOrFail($id);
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
     * Isian bersyarat umur (sama dengan FE yang menonaktifkannya): nilai "ya" ditolak bila umur
     * bulan penuh pada TANGGAL KUNJUNGAN di luar batas. Dulu hanya FE yang membatasi, sehingga
     * lewat API bayi 10 bulan bisa tercatat mendapat obat cacing dan ikut ke ekspor.
     *
     * @param  array<string, array{0: ?int, 1: ?int, 2: string}>  $batas  field => [min, max, pesan]
     */
    private function tolakIsianDiLuarUmur(KunjunganBalita $kunjungan, array $data, array $batas): void
    {
        if (! $kunjungan->balita?->tgl_lahir || ! $kunjungan->tgl_kunjungan) {
            return;
        }
        $umur = (int) Carbon::parse($kunjungan->balita->tgl_lahir)->diffInMonths(Carbon::parse($kunjungan->tgl_kunjungan));

        $galat = [];
        foreach ($batas as $field => [$min, $max, $pesan]) {
            if (! empty($data[$field]) && (($min !== null && $umur < $min) || ($max !== null && $umur > $max))) {
                $galat[$field] = "{$pesan} (usia saat kunjungan: {$umur} bulan).";
            }
        }
        if ($galat) {
            throw ValidationException::withMessages($galat);
        }
    }
}
