<?php

namespace App\Http\Controllers\Api\Jadwal;

use App\Http\Controllers\Controller;
use App\Models\JadwalPosyandu;
use App\Services\JadwalPosyanduService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * @group 5. Jadwal & Operasional
 *
 * Endpoint untuk mengelola jadwal kegiatan posyandu, approval dari Kepala Puskesmas, serta memulai/menutup sesi pelayanan harian.
 */
class JadwalPosyanduController extends Controller
{
    protected $jadwalService;

    public function __construct(JadwalPosyanduService $jadwalService)
    {
        $this->jadwalService = $jadwalService;
    }

    /**
     * Dapatkan semua jadwal posyandu (Admin)
     */
    /**
     * Lihat Semua Jadwal Posyandu
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b> (Data difilter otomatis berdasarkan wilayah Posyandu/jadwal penugasan)</aside>
     *
     * Menampilkan daftar jadwal posyandu (yang akan datang maupun yang sudah lewat).
     *
     * @response 200 { "success": true, "message": "Jadwal posyandu berhasil dimuat.", "data": [] }
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $sessions = $this->jadwalService->getJadwalPosyandu($user);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil memuat semua jadwal posyandu.',
            'data' => $sessions,
        ]);
    }

    /**
     * Dapatkan semua sesi aktif/terjadwal (Untuk Bidan/Kader)
     */
    /**
     * Cek Sesi Posyandu Aktif (Hari Ini)
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Nakes, Kader, Petugas Gizi</b></aside>
     *
     * Mengecek apakah hari ini ada sesi pelayanan Posyandu yang sedang berlangsung.
     *
     * @response 200 { "success": true, "message": "Jadwal aktif ditemukan.", "data": {} }
     * @response 404 { "success": false, "message": "Tidak ada jadwal aktif hari ini." }
     */
    public function current(Request $request)
    {
        $user = auth()->user();
        $sessions = $this->jadwalService->getCurrentJadwalPosyandu($user);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil memuat jadwal posyandu saat ini.',
            'data' => $sessions,
        ]);
    }

    /**
     * Admin Membuat Jadwal
     */
    /**
     * Buat Jadwal Posyandu Baru
     *
     * <aside class="notice">Hak Akses: <b>Koordinator Imunisasi</b></aside>
     *
     * Koordinator Imunisasi mengajukan jadwal posyandu untuk tanggal tertentu.
     * Status default adalah "menunggu_acc".
     *
     * @bodyParam posyandu_id integer required ID Posyandu. Example: 1
     * @bodyParam tanggal_sesi date required Tanggal pelaksanaan sesi posyandu. Example: 2024-10-15
     * @bodyParam petugas array nullable Array ID pengguna (users) yang ditugaskan. Example: [2, 3]
     *
     * @response 201 { "success": true, "message": "Jadwal berhasil diajukan, menunggu persetujuan.", "data": {} }
     * @response 422 { "success": false, "message": "Validasi gagal." }
     */
    public function store(Request $request)
    {
        $request->validate([
            'posyandu_id' => 'required|exists:posyandus,id,deleted_at,NULL',
            'tanggal_sesi' => 'required|date',
            'petugas' => 'nullable|array',
            'petugas.*' => ['integer', Rule::exists('users', 'id')->whereNull('deleted_at')->whereIn('role', explode(',', 'nakes,bidan'))],
        ]);

        $user = auth()->user();


        try {
            $jadwal = $this->jadwalService->storeJadwal(
                $request->only('posyandu_id', 'tanggal_sesi'),
                $request->petugas ?? [],
                $user
            );

            return response()->json([
                'success' => true,
                'message' => 'Jadwal Posyandu berhasil dibuat dan menunggu persetujuan Kepala Puskesmas.',
                'data' => $jadwal,
            ], 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Admin Mengupdate Jadwal
     */
    /**
     * Ubah Jadwal Posyandu
     *
     * <aside class="notice">Hak Akses: <b>Koordinator Imunisasi</b></aside>
     *
     * Mengubah data jadwal posyandu (hanya bisa jika belum disetujui atau batal).
     *
     * @urlParam id integer required ID Jadwal Posyandu. Example: 1
     * @bodyParam posyandu_id integer required ID Posyandu. Example: 1
     * @bodyParam tanggal_sesi date required Tanggal pelaksanaan. Example: 2024-10-15
     * @bodyParam petugas array nullable Array ID pengguna. Example: [2, 3]
     *
     * @response 200 { "success": true, "message": "Jadwal Posyandu berhasil diperbarui.", "data": {} }
     * @response 422 { "success": false, "message": "Validasi gagal." }
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'posyandu_id' => 'required|exists:posyandus,id,deleted_at,NULL',
            'tanggal_sesi' => 'required|date',
            'petugas' => 'nullable|array',
            'petugas.*' => ['integer', Rule::exists('users', 'id')->whereNull('deleted_at')->whereIn('role', explode(',', 'nakes,bidan'))],
        ]);

        $user = auth()->user();


        try {
            $jadwal = JadwalPosyandu::findOrFail($id);
            $jadwal = $this->jadwalService->updateJadwal(
                $jadwal,
                $request->only('posyandu_id', 'tanggal_sesi'),
                $request->petugas ?? [],
                $user
            );

            return response()->json([
                'success' => true,
                'message' => 'Jadwal Posyandu berhasil diperbarui.',
                'data' => $jadwal,
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Admin Menghapus Jadwal
     */
    /**
     * Hapus Jadwal Posyandu
     *
     * <aside class="warning">Hak Akses: <b>Koordinator Imunisasi</b></aside>
     *
     * Menghapus jadwal. Jika sesi sudah pernah berjalan (ada transaksi), jadwal tidak bisa dihapus.
     *
     * @response 200 { "success": true, "message": "Jadwal berhasil dihapus." }
     * @response 403 { "success": false, "message": "Jadwal ini sudah memiliki data pendaftaran." }
     */
    public function destroy($id)
    {
        $user = auth()->user();


        try {
            $jadwal = JadwalPosyandu::findOrFail($id);
            $this->jadwalService->deleteJadwal($jadwal);

            return response()->json([
                'success' => true,
                'message' => 'Jadwal Posyandu berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Admin/Kepala Puskesmas ACC/Reject Jadwal
     */
    /**
     * Persetujuan (Approval) Jadwal
     *
     * <aside class="warning">Hak Akses: <b>Kepala Puskesmas</b></aside>
     *
     * Kepala Puskesmas menyetujui atau menolak pengajuan jadwal posyandu.
     *
     * @bodyParam status_acc string required Status persetujuan ('disetujui' atau 'ditolak'). Example: disetujui
     * @bodyParam alasan_penolakan string nullable Alasan jika ditolak. Example: Tanggal bentrok
     *
     * @response 200 { "success": true, "message": "Status jadwal berhasil diperbarui." }
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'status_acc' => 'required|in:disetujui,ditolak',
            'alasan_penolakan' => 'nullable|string',
        ]);

        $user = auth()->user();


        try {
            $jadwal = JadwalPosyandu::findOrFail($id);
            $jadwal = $this->jadwalService->approveJadwal(
                $jadwal,
                $request->status_acc,
                $request->alasan_penolakan,
                $user
            );

            return response()->json([
                'success' => true,
                'message' => 'Persetujuan jadwal berhasil disimpan.',
                'data' => $jadwal,
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Buka Sesi Hari Ini (Bidan)
     */
    /**
     * Buka Sesi Pelayanan (Start)
     *
     * <aside class="warning">Hak Akses Eksklusif: <b>Bidan</b> (Terbatas pada Posyandu wilayahnya)</aside>
     *
     * Membuka sesi pelayanan pada hari H agar pendaftaran bisa dilakukan.
     *
     * @bodyParam posyandu_id integer required ID Posyandu yang sesinya akan dimulai. Example: 1
     *
     * @response 200 { "success": true, "message": "Sesi Posyandu berhasil dibuka!", "data": {} }
     * @response 422 { "success": false, "message": "Jadwal ini belum disetujui oleh Kepala Puskesmas." }
     */
    public function start(Request $request)
    {
        $request->validate([
            'posyandu_id' => 'required|exists:posyandus,id,deleted_at,NULL',
        ]);

        try {
            $session = $this->jadwalService->startSesi($request->posyandu_id, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Sesi Posyandu berhasil dibuka!',
                'data' => $session,
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    /**
     * Tutup Sesi Aktif & Auto-Mangkir
     */
    /**
     * Tutup Sesi Pelayanan (Close)
     *
     * <aside class="warning">Hak Akses Eksklusif: <b>Bidan</b> (Terbatas pada Posyandu wilayahnya)</aside>
     *
     * Mengakhiri sesi pelayanan posyandu pada hari tersebut.
     *
     * @bodyParam posyandu_id integer required ID Posyandu. Example: 1
     * @bodyParam force boolean nullable Paksa tutup meskipun masih ada kunjungan aktif. Example: true
     *
     * @response 200 { "success": true, "message": "Sesi Posyandu berhasil ditutup. Sistem telah otomatis menyusun Daftar Mangkir untuk keperluan Kunjungan Rumah." }
     * @response 409 { "success": false, "message": "Masih ada kunjungan aktif di Langkah pelayanan.", "active_visits": {} }
     */
    public function close(Request $request)
    {
        $request->validate([
            'posyandu_id' => 'required|exists:posyandus,id,deleted_at,NULL',
            'force' => 'nullable|boolean',
        ]);

        try {
            $session = $this->jadwalService->closeSesi(
                $request->posyandu_id,
                $request->input('force', false),
                auth()->user()
            );

            return response()->json([
                'success' => true,
                'message' => 'Sesi Posyandu berhasil ditutup. Sistem telah otomatis menyusun Daftar Mangkir untuk keperluan Kunjungan Rumah.',
                'data' => $session,
            ]);
        } catch (\Exception $e) {
            $code = $e->getCode();

            // Custom handle for 409 conflict JSON message
            if ($code === 409) {
                $errorData = json_decode($e->getMessage(), true);

                return response()->json([
                    'success' => false,
                    'active_visits' => $errorData['active_visits'],
                    'message' => $errorData['message'],
                ], 409);
            }

            return $this->errorResponse($e);
        }
    }
}
