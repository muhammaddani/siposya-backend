<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\IbuHamil;

/**
 * @group 4. Kelola Sasaran
 *
 * Endpoint pembantu (helper) untuk validasi sasaran.
 */
class SasaranCheckController extends Controller
{
    /**
     * Cek Ketersediaan NIK Sasaran
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * Digunakan secara realtime oleh Frontend untuk mendeteksi apakah NIK sudah digunakan, 
     * dan apakah statusnya aktif atau terhapus (soft-deleted).
     *
     * @urlParam nik string required NIK 16 digit yang ingin dicek. Example: 1301021234567890
     *
     * @response 200 { 
     *   "success": true, 
     *   "data": { 
     *     "is_exists": true, 
     *     "tipe_sasaran": "balita", 
     *     "status": "soft_deleted", 
     *     "nama": "Budi", 
     *     "posyandu_id": 2 
     *   } 
     * }
     * @response 400 { "success": false, "message": "NIK tidak valid, harus 16 digit angka." }
     */
    public function checkNik($nik)
    {
        if (strlen($nik) !== 16 || !is_numeric($nik)) {
            return response()->json([
                'success' => false,
                'message' => 'NIK tidak valid, harus 16 digit angka.'
            ], 400);
        }

        // Cek di Balita
        $balita = Balita::withoutGlobalScope('posyandu_tenant')->withTrashed()->where('nik', $nik)->first();
        if ($balita) {
            return response()->json([
                'success' => true,
                'data' => [
                    'is_exists' => true,
                    'tipe_sasaran' => 'balita',
                    'status' => $balita->trashed() ? 'soft_deleted' : 'aktif',
                    'nama' => $balita->nama_anak,
                    'posyandu_id' => $balita->posyandu_id,
                ]
            ], 200);
        }

        // Cek di Ibu Hamil
        $bumil = IbuHamil::withoutGlobalScope('posyandu_tenant')->withTrashed()->where('nik', $nik)->first();
        if ($bumil) {
            return response()->json([
                'success' => true,
                'data' => [
                    'is_exists' => true,
                    'tipe_sasaran' => 'ibu_hamil',
                    'status' => $bumil->trashed() ? 'soft_deleted' : 'aktif',
                    'nama' => $bumil->nama_ibu,
                    'posyandu_id' => $bumil->posyandu_id,
                ]
            ], 200);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'is_exists' => false
            ]
        ], 200);
    }
}
