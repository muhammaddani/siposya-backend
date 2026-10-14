<?php

namespace App\Services;

use App\Models\KunjunganBalita;
use App\Models\JadwalPosyandu;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Services\ZScoreCalculator;

class KunjunganBalitaService
{


    /**
     * Get detailed Kunjungan by ID
     */
    public function getKunjunganById(int $id, $user): KunjunganBalita
    {
        $query = KunjunganBalita::with([
            'balita', 'jadwalPosyandu', 'kaderPendaftaran', 'kaderPengukur', 
            'kaderPencatat', 'nakesTindakan', 'kaderPenyuluh',
            'balita.nagari', 'balita.posyandu'
        ]);

        if (!in_array($user->role, ['admin', 'kepala_puskesmas', 'koordinator_imunisasi', 'koordinator_gizi', 'nakes', 'petugas_gizi'])) {
            $posyanduIds = $user->posyandus->pluck('id')->toArray();
            $query->whereHas('balita', function ($q) use ($posyanduIds) {
                $q->whereIn('posyandu_id', $posyanduIds);
            });
        }

        return $query->findOrFail($id);
    }

    private function checkRoleAccess($kunjungan, $user, int $meja): bool
    {
        $userRole = $user->role;
        $tanggalSesi = $kunjungan->jadwalPosyandu ? $kunjungan->jadwalPosyandu->tanggal_sesi : $kunjungan->tgl_kunjungan;
        $isPastVisit = ! \Carbon\Carbon::parse($tanggalSesi)->isToday();
        $isSweeping = $kunjungan->jenis_kunjungan === 'kunjungan_rumah';

        $isLocked = false;
        if (! $isSweeping) {
            $isLocked = $isPastVisit;
        } else {
            if ($kunjungan->status_pelayanan === 'selesai' && $kunjungan->tgl_kunjungan) {
                $isLocked = ! \Carbon\Carbon::parse($kunjungan->tgl_kunjungan)->isToday();
            }
        }

        if ($isLocked) {
            if ($userRole !== 'bidan') {
                throw new \Exception('Data kunjungan telah dikunci. Hanya Bidan yang dapat merevisi riwayat lama.', 403);
            }
        } else {
            if ($isSweeping) {
                if (! in_array($userRole, ['kader', 'bidan', 'nakes'])) {
                    throw new \Exception('Akses ditolak. Saat Sweeping, hanya Kader, Bidan, atau Tenaga Kesehatan yang berhak.', 403);
                }
            } else {
                if ($meja === 4) {
                    if (! in_array($userRole, ['bidan', 'nakes'])) {
                        throw new \Exception('Tindakan medis hanya dapat diisi oleh Bidan atau Tenaga Kesehatan.', 403);
                    }
                } else {
                    if ($userRole !== 'kader') {
                        throw new \Exception('Saat sesi Posyandu berlangsung, Langkah ' . $meja . ' hanya boleh dilakukan oleh Kader.', 403);
                    }
                }
            }
        }

        return $isLocked;
    }

    /**
     * Handle Langkah 1 Check-In Logic
     */
    public function checkInBalita(\App\Models\Balita $balita, int $userId): array
    {
        $session = JadwalPosyandu::where('posyandu_id', $balita->posyandu_id)
            ->where('status', 'aktif')
            ->first();

        if (!$session) {
            throw new \Exception('Gagal Mendaftar: Sesi Posyandu belum dibuka oleh Bidan.', 422);
        }

        $cekKunjungan = KunjunganBalita::where('balita_id', $balita->id)
            ->where('jadwal_posyandu_id', $session->id)
            ->first();

        if ($cekKunjungan) {
            throw new \Exception('Balita ini sudah melakukan check-in hari ini.', 422);
        }

        try {
            DB::beginTransaction();
            $kunjungan = KunjunganBalita::create([
                'balita_id' => $balita->id,
                'jadwal_posyandu_id' => $session->id,
                'tgl_kunjungan' => $session->tanggal_sesi,
                'status_pelayanan' => 'antri_meja_2',
                'jenis_kunjungan' => 'posyandu',
                'kader_pendaftaran_id' => $userId
            ]);
            DB::commit();

            return ['data' => $kunjungan, 'message' => 'Check-in berhasil.'];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Handle Langkah 2 Ukur Logic
     */
    public function ukurBalita(KunjunganBalita $kunjungan, array $data, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 2);

        if ($isLocked) {
            $pesan = 'Revisi historis data berhasil disimpan oleh Bidan.';
        } else {
            if ($kunjungan->status_pelayanan === 'antri_meja_2') {
                $kunjungan->status_pelayanan = 'antri_meja_3';
                $pesan = 'Pengukuran berhasil disimpan.';
            } else {
                $pesan = 'Revisi pengukuran berhasil disimpan.';
            }
        }


        DB::beginTransaction();
        try {


            $kunjungan->berat = $data['berat'];
            $kunjungan->tinggi = $data['tinggi'];
            $kunjungan->lila = $data['lila'] ?? null;
            $kunjungan->lingkar_kepala = $data['lingkar_kepala'] ?? null;
            $kunjungan->cara_ukur = $data['cara_ukur'];
            $kunjungan->pitting_edema = $data['pitting_edema'] ?? null;
            


            $kunjungan->kader_pengukur_id = $user->id;

            $kunjungan->save();
            DB::commit();

            return ['data' => $kunjungan, 'message' => $pesan];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Handle Langkah 3 Catat KIA Logic
     */
    public function catatKia(KunjunganBalita $kunjungan, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 3);

        if ($isLocked) {
            $pesan = 'Revisi historis pencatatan KIA berhasil dikonfirmasi oleh Bidan.';
        } else {
            if ($kunjungan->status_pelayanan !== 'antri_meja_3' && $kunjungan->jenis_kunjungan !== 'kunjungan_rumah') {
                throw new \Exception('Akses ditolak. Balita belum melewati Langkah 2 atau tidak sedang dalam antrean Langkah 3.', 422);
            }
            $pesan = 'Pencatatan Buku KIA selesai. Arahkan balita ke antrean Langkah 4.';
        }


        $kunjungan->kader_pencatat_id = $user->id;

        if ($kunjungan->status_pelayanan === 'antri_meja_3') {
            $kunjungan->status_pelayanan = 'antri_meja_4';
        }

        $kunjungan->save();
        return ['data' => $kunjungan, 'message' => $pesan];
    }

    /**
     * Handle Langkah 4 Tindakan Medis Logic
     */
    public function tindakanMedis(KunjunganBalita $kunjungan, array $data, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 4);

        if ($isLocked) {
            $pesan = 'Revisi medis historis berhasil disimpan.';
        } else {
            if ($kunjungan->jenis_kunjungan !== 'kunjungan_rumah' && in_array($kunjungan->status_pelayanan, ['antri_meja_2', 'antri_meja_3'])) {
                throw new \Exception('Akses ditolak. Pasien belum melewati Langkah 3.', 422);
            }

            if ($kunjungan->status_pelayanan === 'antri_meja_4') {
                $kunjungan->status_pelayanan = 'antri_meja_5';
                $pesan = 'Tindakan medis tersimpan. Arahkan balita ke antrean Langkah 5.';
            } else {
                $pesan = 'Revisi tindakan berhasil disimpan.';
            }
        }


        DB::beginTransaction();
        try {
            $kunjungan->fill($data);
            $kunjungan->nakes_tindakan_id = $user->id;
            $kunjungan->save();
            DB::commit();

            return ['data' => $kunjungan, 'message' => $pesan];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Handle Langkah 5 Edukasi Logic
     */
    public function edukasi(KunjunganBalita $kunjungan, array $data, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 5);

        if ($isLocked) {
            $pesan = 'Revisi historis data edukasi dan lingkungan berhasil disimpan oleh Bidan.';
        } else {
            if ($kunjungan->jenis_kunjungan !== 'kunjungan_rumah' && in_array($kunjungan->status_pelayanan, ['antri_meja_2', 'antri_meja_3', 'antri_meja_4'])) {
                throw new \Exception('Akses ditolak. Pasien belum melewati Langkah 4.', 422);
            }

            if ($kunjungan->status_pelayanan === 'antri_meja_5') {
                $kunjungan->status_pelayanan = 'selesai';
                $pesan = 'Pelayanan Langkah 5 selesai. Seluruh rangkaian Posyandu pasien ini telah tuntas.';
            } else {
                $pesan = 'Revisi data edukasi hari ini berhasil disimpan.';
            }
        }


        DB::beginTransaction();
        try {
            $dbData = [];
            if (array_key_exists('asi_eksklusif', $data)) $dbData['asi_eksklusif'] = $data['asi_eksklusif'];
            if (array_key_exists('mt_pangan_lokal', $data)) $dbData['mt_pangan_lokal'] = $data['mt_pangan_lokal'];
            if (array_key_exists('mpasi_mbs_prohe_sesuai', $data)) $dbData['mpasi_mbs_prohe'] = $data['mpasi_mbs_prohe_sesuai'];
            if (array_key_exists('mbg', $data)) $dbData['mbg'] = $data['mbg'];
            if (array_key_exists('kelas_ibu_balita', $data)) $dbData['kelas_ibu_balita'] = $data['kelas_ibu_balita'];
            if (array_key_exists('edukasi', $data)) $dbData['edukasi'] = $data['edukasi'];

            $kunjungan->fill($dbData);
            $kunjungan->kader_penyuluh_id = $user->id;
            $kunjungan->save();
            DB::commit();

            return ['data' => $kunjungan, 'message' => $pesan];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Handle Kunjungan Rumah Logic
     */
    public function kunjunganRumah(KunjunganBalita $kunjungan, array $data, $user): array
    {
        if ($kunjungan->status_pelayanan !== 'mangkir') {
            throw new \Exception('Data ini bukan mangkir. Tidak bisa dilakukan sweeping.', 422);
        }

        DB::beginTransaction();
        try {
            $kunjungan->tgl_kunjungan = Carbon::today(); 
            $kunjungan->berat = $data['berat'];
            $kunjungan->tinggi = $data['tinggi'];
            $kunjungan->cara_ukur = $data['cara_ukur'];
            $kunjungan->jenis_kunjungan = 'kunjungan_rumah';
            $kunjungan->status_pelayanan = 'selesai';
            $kunjungan->kader_pengukur_id = $user->id;

            $umurBulan = ZScoreCalculator::calculateAgeInMonths($kunjungan->balita->tgl_lahir, $kunjungan->tgl_kunjungan);
            $jk = $kunjungan->balita->jenis_kelamin;

            $bbu = ZScoreCalculator::calculateBBU($umurBulan, $jk, $data['berat']);
            $kunjungan->z_score_bb_u = $bbu['z_score'];
            $kunjungan->status_gizi_bb_u = $bbu['status'];

            $tbu = ZScoreCalculator::calculateTBU($umurBulan, $jk, $data['tinggi'], $data['cara_ukur']);
            $kunjungan->z_score_tb_u = $tbu['z_score'];
            $kunjungan->status_gizi_tb_u = $tbu['status'];

            $bbtb = ZScoreCalculator::calculateBBTB($umurBulan, $jk, $data['tinggi'], $data['berat'], $data['cara_ukur']);
            $kunjungan->z_score_bb_tb = $bbtb['z_score'];
            $kunjungan->status_gizi_bb_tb = $bbtb['status'];

            $kunjungan->save();
            DB::commit();

            return ['data' => $kunjungan, 'message' => 'Kunjungan rumah berhasil dicatat.'];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
