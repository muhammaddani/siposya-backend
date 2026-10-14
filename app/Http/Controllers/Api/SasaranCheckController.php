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
     * dan apakah statusnya aktif atau terhapus (soft-deleted). Nama & posyandu sasaran di luar
     * posyandu user disamarkan (contoh: "S*** A***", posyandu_id null). Dibatasi 30 permintaan/menit.
     *
     * @urlParam nik string required NIK 16 digit yang ingin dicek. Example: 1301021234567890
     *
     * @response 200 { 
     *   "success": true, 
     *   "data": { 
     *     "is_exists": true, 
     *     "tipe_sasaran": "balita", 
     *     "status": "soft_deleted", 
     *     "nama": "B***",
     *     "posyandu_id": null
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

        // Pencarian sengaja lintas posyandu (alur mutasi), tetapi identitas sasaran di luar
        // posyandu user disamarkan agar endpoint ini tidak membocorkan data pribadi.
        $balita = Balita::withoutGlobalScope('posyandu_tenant')->withTrashed()->where('nik', $nik)->first();
        if ($balita) {
            return $this->hasilDitemukan('balita', $balita, $balita->nama_anak);
        }

        $bumil = IbuHamil::withoutGlobalScope('posyandu_tenant')->withTrashed()->where('nik', $nik)->first();
        if ($bumil) {
            return $this->hasilDitemukan('ibu_hamil', $bumil, $bumil->nama_ibu);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'is_exists' => false
            ]
        ], 200);
    }

    private function hasilDitemukan(string $tipe, $sasaran, ?string $nama)
    {
        $posyanduUser = auth()->user()->posyandus->pluck('id')->all();
        $milikSendiri = in_array($sasaran->posyandu_id, $posyanduUser);

        return response()->json([
            'success' => true,
            'data' => [
                'is_exists' => true,
                'tipe_sasaran' => $tipe,
                'status' => $sasaran->trashed() ? 'soft_deleted' : 'aktif',
                'nama' => $milikSendiri ? $nama : $this->samarkanNama($nama),
                'posyandu_id' => $milikSendiri ? $sasaran->posyandu_id : null,
            ],
        ], 200);
    }

    /** "Siti Aminah" -> "S*** A***" */
    private function samarkanNama(?string $nama): string
    {
        return collect(preg_split('/\s+/', trim((string) $nama), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)).'***')
            ->implode(' ');
    }
}
