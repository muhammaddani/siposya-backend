<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreEvaluasiMpasiRequest;
use App\Http\Requests\Api\UpdateEvaluasiMpasiRequest;
use App\Models\Balita;
use App\Models\EvaluasiMpasiBalita;
use App\Services\EvaluasiMpasiBalitaService;
use Illuminate\Http\JsonResponse;

/**
 * @group 6. Pelayanan & Kunjungan
 *
 * Endpoint untuk mencatat dan memantau evaluasi Pemberian Makanan Pendamping ASI (MPASI) pada balita.
 */
class EvaluasiMpasiBalitaController extends Controller
{
    protected $evaluasiService;

    public function __construct(EvaluasiMpasiBalitaService $evaluasiService)
    {
        $this->evaluasiService = $evaluasiService;
    }

    /**
     * Lihat Riwayat Evaluasi MPASI
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan riwayat evaluasi MPASI untuk balita tertentu.
     *
     * @urlParam id string required ID Balita. Example: 1
     *
     * @response 200 { "success": true, "message": "Riwayat evaluasi MPASI berhasil dimuat.", "data": [] }
     * @response 404 { "success": false, "message": "Data Balita tidak ditemukan." }
     */
    public function index(string $id): JsonResponse
    {
        $balita = Balita::findOrFail($id);
        $this->checkPosyanduAccess($balita->posyandu_id, null, true);
        
        $evaluasi = $this->evaluasiService->getEvaluasiByBalitaId($balita->id, auth()->user());

        return response()->json([
            'success' => true,
            'message' => 'Riwayat evaluasi MPASI berhasil dimuat.',
            'data' => $evaluasi,
        ], 200);
    }

    /**
     * Catat Evaluasi MPASI Baru
     *
     * <aside class="notice">
     * Hak Akses Berdasarkan Kondisi:
     * <ul>
     * <li><b>Posyandu Aktif (Hari H):</b> Kader</li>
     * <li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
     * </ul>
     * </aside>
     *
     * Menambahkan catatan evaluasi MPASI baru untuk balita. Evaluasi harus dicatat HARI INI pada
     * kunjungan balita (check-in atau sweeping, bukan mangkir) di sesi jadwal MPASI yang dikirim.
     * Evaluasi dibatasi maksimal 1 kali per triwulan kalender.
     *
     * @response 201 { "success": true, "message": "Evaluasi MPASI berhasil disimpan.", "data": {} }
     * @response 422 { "success": false, "message": "Data gagal disimpan: Balita sudah memiliki catatan evaluasi MPASI pada triwulan ini." }
     * @response 422 { "success": false, "message": "Evaluasi MPASI harus dicatat pada kunjungan balita di sesi jadwal MPASI ini. Balita belum tercatat hadir di sesi tersebut atau belum dikunjungi (sweeping) hari ini." }
     */
    public function store(StoreEvaluasiMpasiRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $balita = Balita::findOrFail($validated['balita_id']);
        $this->checkPosyanduAccess($balita->posyandu_id);
        // Evaluasi milik posyandu sesi jadwal MPASI-nya; pencatat juga harus berhak di sana.
        $this->checkPosyanduAccess((new EvaluasiMpasiBalita($validated))->posyanduPemilikId());

        $data = $validated;
        $data['balita_id'] = $balita->id;

        $evaluasi = $this->evaluasiService->storeEvaluasi($data, auth()->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Evaluasi MPASI berhasil disimpan.',
            'data' => $evaluasi,
        ], 201);
    }

    /**
     * Perbarui Evaluasi MPASI
     *
     * <aside class="notice">
     * Hak Akses Berdasarkan Kondisi:
     * <ul>
     * <li><b>Posyandu Aktif (Hari H):</b> Kader, Petugas Gizi, Koordinator Gizi</li>
     * <li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes, Petugas Gizi, Koordinator Gizi</li>
     * <li><b>Revisi Historis (Data Lama):</b> Petugas Gizi (berjadwal), Koordinator Gizi</li>
     * </ul>
     * </aside>
     *
     * Memperbarui data evaluasi MPASI yang sudah pernah dicatat sebelumnya.
     *
     * @response 200 { "success": true, "message": "Evaluasi MPASI berhasil diperbarui.", "data": {} }
     * @response 404 { "success": false, "message": "Data evaluasi tidak ditemukan." }
     * @response 422 { "success": false, "message": "Input tidak valid." }
     */
    public function update(UpdateEvaluasiMpasiRequest $request, string $id): JsonResponse
    {
        $evaluasi = EvaluasiMpasiBalita::with(['balita' => function($q) {
            $q->withoutGlobalScopes();
        }])->findOrFail($id);
        
        if ($evaluasi->balita && \Carbon\Carbon::parse($evaluasi->tanggal_monitoring)->isToday()) {
            $this->checkPosyanduAccess($evaluasi->posyanduPemilikId());
        }
        
        $data = $request->validated();

        $evaluasi = $this->evaluasiService->updateEvaluasi($evaluasi, $data, auth()->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Evaluasi MPASI berhasil diperbarui.',
            'data' => $evaluasi,
        ]);
    }

    /**
     * Hapus Evaluasi MPASI
     *
     * <aside class="warning">
     * Hak Akses Eksklusif: <b>Ahli Gizi</b>
     * <ul>
     * <li><b>Data Baru (Hari H):</b> Petugas Gizi, Koordinator Gizi</li>
     * <li><b>Revisi Historis (Data Lama):</b> Petugas Gizi (berjadwal), Koordinator Gizi</li>
     * </ul>
     * </aside>
     *
     * Menghapus catatan evaluasi MPASI tertentu secara aman (Soft Delete).
     *
     * @response 200 { "success": true, "message": "Evaluasi MPASI berhasil dihapus." }
     * @response 404 { "success": false, "message": "Data evaluasi tidak ditemukan." }
     */
    public function destroy(string $id): JsonResponse
    {
        $evaluasi = EvaluasiMpasiBalita::with(['balita' => function($q) {
            $q->withoutGlobalScopes();
        }])->findOrFail($id);
        
        if ($evaluasi->balita && \Carbon\Carbon::parse($evaluasi->tanggal_monitoring)->isToday()) {
            $this->checkPosyanduAccess($evaluasi->posyanduPemilikId());
        }
        
        $this->evaluasiService->deleteEvaluasi($evaluasi, auth()->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Evaluasi MPASI berhasil dihapus.',
        ]);
    }
}
