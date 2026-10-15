<?php

namespace App\Http\Controllers\Api\Jadwal;

use App\Http\Controllers\Controller;
use App\Models\JadwalMonitoringMpasi;
use App\Services\JadwalMonitoringMpasiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * @group 5. Jadwal & Operasional
 *
 * Endpoint khusus bagi Koordinator Gizi dan Kepala Puskesmas untuk mengelola jadwal Petugas Gizi.
 */
class JadwalMonitoringMpasiController extends Controller
{
    protected $jadwalMpasiService;

    public function __construct(JadwalMonitoringMpasiService $jadwalMpasiService)
    {
        $this->jadwalMpasiService = $jadwalMpasiService;
    }

    /**
     * Lihat Semua Jadwal Gizi/MPASI
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b> (Data difilter otomatis berdasarkan wilayah Posyandu/jadwal penugasan)</aside>
     *
     * Menampilkan daftar jadwal posyandu mana saja yang sudah ditugaskan petugas gizi.
     *
     * @response 200 { "success": true, "message": "Berhasil memuat jadwal monitoring MPASI.", "data": [] }
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $sessions = $this->jadwalMpasiService->getJadwalMpasi($user);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil memuat jadwal monitoring MPASI.',
            'data' => $sessions,
        ]);
    }

    /**
     * Buat Jadwal MPASI Baru
     *
     * <aside class="notice">Hak Akses: <b>Koordinator Gizi</b></aside>
     *
     * Koordinator Gizi mengajukan jadwal MPASI dengan menugaskan petugas gizi ke jadwal posyandu tertentu.
     *
     * @bodyParam jadwal_posyandu_id integer required ID Jadwal Posyandu (yang akan didatangi). Example: 1
     * @bodyParam petugas integer[] nullable Array ID Petugas Gizi yang ditugaskan. Example: [3, 4]
     *
     * @response 201 { "success": true, "message": "Jadwal Monitoring MPASI berhasil dibuat dan menunggu persetujuan.", "data": {} }
     * @response 422 { "success": false, "message": "Jadwal ini sudah memiliki plot petugas gizi." }
     * @response 422 { "success": false, "message": "Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang sudah aktif atau selesai." }
     * @response 422 { "success": false, "message": "Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang telah ditolak." }
     * @response 422 { "success": false, "message": "Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang tanggalnya sudah lewat." }
     */
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_posyandu_id' => [
                'required',
                'exists:jadwal_posyandus,id',
                \Illuminate\Validation\Rule::unique('jadwal_monitoring_mpasis')->whereNull('deleted_at')
            ],
            'petugas' => 'nullable|array',
            'petugas.*' => ['integer', Rule::exists('users', 'id')->whereNull('deleted_at')->whereIn('role', explode(',', 'petugas_gizi'))],
        ]);

        $user = auth()->user();


        try {
            $jadwal = $this->jadwalMpasiService->storeJadwal(
                $request->only('jadwal_posyandu_id'),
                $request->petugas ?? [],
                $user
            );

            return response()->json([
                'success' => true,
                'message' => 'Jadwal Monitoring MPASI berhasil dibuat dan menunggu persetujuan Kepala Puskesmas.',
                'data' => $jadwal,
            ], 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Ubah Penugasan Petugas Gizi
     *
     * <aside class="notice">Hak Akses: <b>Koordinator Gizi</b></aside>
     *
     * Koordinator Gizi mengubah daftar petugas gizi (jika jadwal belum disetujui).
     *
     * @bodyParam petugas integer[] nullable Array ID Petugas Gizi yang ditugaskan. Example: [4]
     *
     * @response 200 { "success": true, "message": "Jadwal Monitoring MPASI berhasil diperbarui." }
     * @response 422 { "success": false, "message": "Tidak bisa diubah karena sudah disetujui." }
     * @response 422 { "success": false, "message": "Tidak dapat mengubah jadwal MPASI pada jadwal Posyandu yang sudah aktif atau selesai." }
     * @response 422 { "success": false, "message": "Tidak dapat mengubah jadwal MPASI yang tanggal pelaksanaannya sudah lewat." }
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'petugas' => 'nullable|array',
            'petugas.*' => ['integer', Rule::exists('users', 'id')->whereNull('deleted_at')->whereIn('role', explode(',', 'petugas_gizi'))],
        ]);

        $user = auth()->user();


        try {
            $jadwal = JadwalMonitoringMpasi::findOrFail($id);
            $jadwal = $this->jadwalMpasiService->updateJadwal(
                $jadwal,
                $request->petugas ?? [],
                $user
            );

            return response()->json([
                'success' => true,
                'message' => 'Jadwal Monitoring MPASI berhasil diperbarui.',
                'data' => $jadwal,
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Hapus Jadwal MPASI
     *
     * <aside class="warning">Hak Akses: <b>Koordinator Gizi</b></aside>
     *
     * Koordinator Gizi membatalkan pengajuan jadwal MPASI.
     *
     * @response 200 { "success": true, "message": "Jadwal Monitoring MPASI berhasil dihapus." }
     */
    public function destroy($id)
    {
        $user = auth()->user();

        try {
            $jadwal = JadwalMonitoringMpasi::findOrFail($id);
            $this->jadwalMpasiService->deleteJadwal($jadwal);

            return response()->json([
                'success' => true,
                'message' => 'Jadwal Monitoring MPASI berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Persetujuan (Approval) Jadwal MPASI
     *
     * <aside class="warning">Hak Akses: <b>Kepala Puskesmas</b></aside>
     *
     * Kepala Puskesmas menyetujui atau menolak penugasan petugas gizi ke lapangan.
     *
     * @bodyParam status_acc string required Status persetujuan ('disetujui' atau 'ditolak'). Example: disetujui
     * @bodyParam alasan_penolakan string nullable Alasan jika ditolak. Example: Kurang personil
     *
     * @response 200 { "success": true, "message": "Persetujuan jadwal MPASI berhasil disimpan." }
     * @response 422 { "success": false, "message": "Input tidak valid." }
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'status_acc' => 'required|in:disetujui,ditolak',
            'alasan_penolakan' => 'nullable|string',
        ]);

        $user = auth()->user();


        try {
            $jadwal = JadwalMonitoringMpasi::findOrFail($id);
            $jadwal = $this->jadwalMpasiService->approveJadwal(
                $jadwal,
                $request->status_acc,
                $request->alasan_penolakan,
                $user
            );

            return response()->json([
                'success' => true,
                'message' => 'Persetujuan jadwal MPASI berhasil disimpan.',
                'data' => $jadwal,
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }
}
