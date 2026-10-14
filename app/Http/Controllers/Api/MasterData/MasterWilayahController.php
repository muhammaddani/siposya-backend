<?php

namespace App\Http\Controllers\Api\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Services\MasterWilayahService;
use Illuminate\Http\Request;

/**
 * @group 2. Master Data
 *
 * Endpoint tertutup khusus Admin untuk mengelola data wilayah administratif Posyandu.
 */
class MasterWilayahController extends Controller
{
    protected $wilayahService;

    public function __construct(MasterWilayahService $wilayahService)
    {
        $this->wilayahService = $wilayahService;
    }

    // ==========================================
    // BAGIAN 1: NAGARI
    // ==========================================

    /**
     * Daftar Nagari / Desa
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan daftar Nagari beserta jumlah Posyandu yang ada di dalamnya.
     *
     * @response 200 { "success": true, "message": "Data nagari berhasil dimuat.", "data": {} }
     */
    public function getNagari()
    {
        $nagari = $this->wilayahService->getSemuaNagari();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Nagari berhasil dimuat.',
            'data' => $nagari,
        ], 200);
    }

    /**
     * Tambah Nagari
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     *
     * @bodyParam nama_nagari string required Nama Nagari. Example: Sukamaju
     *
     * @response 201 { "success": true, "message": "Data Nagari berhasil ditambahkan.", "data": {} }
     * @response 422 { "success": false, "message": "Nama nagari sudah ada." }
     */
    public function storeNagari(Request $request)
    {
        $validatedData = $request->validate([
            'nama_nagari' => 'required|string|max:255|unique:nagaris,nama_nagari',
        ]);

        $nagari = $this->wilayahService->storeNagari($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Data Nagari berhasil ditambahkan.',
            'data' => $nagari,
        ], 201);
    }

    /**
     * Ubah Nagari
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     *
     * @urlParam id integer required ID Nagari. Example: 1
     * @bodyParam nama_nagari string required Nama Nagari baru. Example: Sukamaju Baru
     *
     * @response 200 { "success": true, "message": "Data Nagari berhasil diperbarui.", "data": {} }
     * @response 422 { "success": false, "message": "Nama nagari sudah ada." }
     */
    public function updateNagari(Request $request, $id)
    {
        $nagari = Nagari::findOrFail($id);

        $validatedData = $request->validate([
            'nama_nagari' => 'required|string|max:255|unique:nagaris,nama_nagari,'.$id,
        ]);

        $nagari = $this->wilayahService->updateNagari($nagari, $validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Data Nagari berhasil diperbarui.',
            'data' => $nagari,
        ], 200);
    }

    /**
     * Hapus Nagari
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     *
     * @urlParam id integer required ID Nagari. Example: 1
     *
     * @response 200 { "success": true, "message": "Data Nagari berhasil dihapus." }
     * @response 400 { "success": false, "message": "Gagal menghapus Nagari karena masih terdapat Posyandu terkait." }
     */
    public function destroyNagari($id)
    {
        try {
            $this->wilayahService->deleteNagari($id);

            return response()->json([
                'success' => true,
                'message' => 'Data Nagari berhasil dihapus.',
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }

    // ==========================================
    // BAGIAN 2: POSYANDU
    // ==========================================

    /**
     * Daftar Seluruh Posyandu
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * Menampilkan daftar posyandu yang ada di seluruh kecamatan (bersifat global dan terbuka).
     *
     * @queryParam search string nullable Pencarian nama posyandu. Example: Mawar
     * @queryParam nagari_id integer nullable Filter berdasarkan ID Nagari. Example: 1
     * @queryParam page integer nullable Halaman data (untuk pagination). Example: 1
     *
     * @response 200 { "success": true, "message": "Data posyandu berhasil dimuat.", "data": {} }
     */
    public function indexPosyandu(Request $request)
    {
        $posyandus = $this->wilayahService->getPaginatedPosyandu(
            $request->search,
            $request->nagari_id,
            $request->page
        );

        return response()->json([
            'success' => true,
            'message' => 'Daftar Posyandu berhasil dimuat.',
            'data' => $posyandus,
        ], 200);
    }

    /**
     * Tambah Posyandu Baru
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     *
     * @bodyParam nagari_id integer required ID Nagari tempat Posyandu berada.
     * @bodyParam nama_posyandu string required Nama posyandu.
     * @bodyParam alamat_lengkap string required Alamat lengkap atau jorong posyandu.
     *
     * @response 201 { "success": true, "message": "Posyandu berhasil ditambahkan.", "data": {} }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function storePosyandu(Request $request)
    {
        $validatedData = $request->validate([
            'nama_posyandu' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'nagari_id' => 'required|exists:nagaris,id',
        ]);

        $posyandu = $this->wilayahService->storePosyandu($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Data Posyandu baru berhasil ditambahkan.',
            'data' => $posyandu,
        ], 201);
    }

    /**
     * Detail Posyandu
     *
     * <aside class="notice">Hak Akses: <b>Semua Role</b></aside>
     *
     * @urlParam id integer required ID Posyandu.
     *
     * @response 200 { "success": true, "message": "Data posyandu berhasil dimuat.", "data": {} }
     */
    public function showPosyandu($id)
    {
        $posyandu = $this->wilayahService->getPosyanduById($id);

        return response()->json([
            'success' => true,
            'data' => $posyandu,
        ], 200);
    }

    /**
     * Ubah Posyandu
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     *
     * @urlParam id integer required ID Posyandu.
     *
     * @bodyParam nagari_id integer required ID Nagari tempat Posyandu berada.
     * @bodyParam nama_posyandu string required Nama posyandu.
     * @bodyParam alamat_lengkap string required Alamat lengkap posyandu.
     *
     * @response 200 { "success": true, "message": "Posyandu berhasil diubah." }
     * @response 422 { "success": false, "message": "Data tidak valid." }
     */
    public function updatePosyandu(Request $request, $id)
    {
        $posyandu = Posyandu::findOrFail($id);

        $validatedData = $request->validate([
            'nama_posyandu' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'nagari_id' => 'required|exists:nagaris,id',
        ]);

        $posyandu = $this->wilayahService->updatePosyandu($posyandu, $validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Data Posyandu berhasil diperbarui.',
            'data' => $posyandu,
        ], 200);
    }

    /**
     * Hapus Posyandu
     *
     * <aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
     * Posyandu tidak bisa dihapus jika masih ada petugas atau data yang terikat.
     *
     * @urlParam id integer required ID Posyandu.
     *
     * @response 200 { "success": true, "message": "Posyandu berhasil dihapus." }
     * @response 422 { "success": false, "message": "Gagal menghapus. Masih ada data sasaran Balita/Ibu Hamil atau Petugas yang terdaftar di Posyandu ini." }
     */
    public function destroyPosyandu($id)
    {
        try {
            $posyandu = Posyandu::findOrFail($id);
            $this->wilayahService->deletePosyandu($posyandu);

            return response()->json([
                'success' => true,
                'message' => 'Data Posyandu berhasil dihapus.',
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e);
        }
    }
}
