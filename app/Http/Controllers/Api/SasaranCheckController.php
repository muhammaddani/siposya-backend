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

    /**
     * Cek Kemungkinan Data Dobel
     *
     * <aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
     *
     * Dipanggil FE sebelum mendaftarkan sasaran baru. Sasaran AKTIF dengan identitas yang sama
     * (balita: tanggal lahir + NIK ibu; ibu hamil: nama + tanggal lahir) tetapi NIK berbeda
     * kemungkinan anak/ibu yang sama (mis. dulu didaftarkan dengan NIK sementara). Petugas
     * disarankan memperbarui NIK data lama agar riwayatnya tetap utuh. Identitas di luar
     * posyandu user disamarkan.
     *
     * @queryParam tipe string required balita atau ibu_hamil. Example: balita
     * @queryParam nik string NIK yang akan didaftarkan (dikecualikan dari hasil). Example: 1301021234567890
     * @queryParam tgl_lahir date Tanggal lahir balita / ibu. Example: 2025-01-15
     * @queryParam nik_ortu string NIK ibu (khusus balita). Example: 1301024107950001
     * @queryParam nama string Nama ibu (khusus ibu hamil). Example: Siti Aminah
     */
    public function checkDuplikat(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'tipe' => 'required|in:balita,ibu_hamil',
            'nik' => 'nullable|string|max:16',
            'tgl_lahir' => 'required|date',
            'nik_ortu' => 'required_if:tipe,balita|nullable|string|max:16',
            'nama' => 'required_if:tipe,ibu_hamil|nullable|string|max:255',
        ]);

        if ($data['tipe'] === 'balita') {
            $kandidat = Balita::withoutGlobalScope('posyandu_tenant')->with('posyandu:id,nama_posyandu')
                ->whereDate('tgl_lahir', $data['tgl_lahir'])->where('nik_ortu', $data['nik_ortu'])
                ->when($data['nik'] ?? null, fn ($q, $nik) => $q->where('nik', '!=', $nik))
                ->limit(5)->get()->map(fn ($b) => [$b, $b->nama_anak, $b->tgl_lahir]);
        } else {
            $kandidat = IbuHamil::withoutGlobalScope('posyandu_tenant')->with('posyandu:id,nama_posyandu')
                ->whereDate('tanggal_lahir', $data['tgl_lahir'])
                ->whereRaw('LOWER(TRIM(nama_ibu)) = ?', [mb_strtolower(trim($data['nama']))])
                ->when($data['nik'] ?? null, fn ($q, $nik) => $q->where('nik', '!=', $nik))
                ->limit(5)->get()->map(fn ($i) => [$i, $i->nama_ibu, $i->tanggal_lahir]);
        }

        $posyanduUser = auth()->user()->posyandus->pluck('id')->all();

        return response()->json([
            'success' => true,
            'data' => $kandidat->map(function ($k) use ($posyanduUser) {
                [$sasaran, $nama, $tglLahir] = $k;
                $milikSendiri = in_array($sasaran->posyandu_id, $posyanduUser);

                return [
                    'id' => $milikSendiri ? $sasaran->id : null,
                    'milik_sendiri' => $milikSendiri,
                    'nama' => $milikSendiri ? $nama : $this->samarkanNama($nama),
                    'tgl_lahir' => \Carbon\Carbon::parse($tglLahir)->toDateString(),
                    'nama_posyandu' => $milikSendiri ? $sasaran->posyandu?->nama_posyandu : null,
                    'nik_akhir' => $milikSendiri ? substr((string) $sasaran->nik, -4) : null,
                ];
            })->values(),
        ]);
    }

    /** "Siti Aminah" -> "S*** A***" */
    private function samarkanNama(?string $nama): string
    {
        return collect(preg_split('/\s+/', trim((string) $nama), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)).'***')
            ->implode(' ');
    }
}
