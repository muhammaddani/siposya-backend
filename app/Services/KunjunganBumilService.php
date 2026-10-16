<?php

namespace App\Services;

use App\Models\User;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBumil;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class KunjunganBumilService
{


    /**
     * Dapatkan detail kunjungan by ID
     */
    public function getKunjunganById(int $id, $user): KunjunganBumil
    {
        // Baca: pemilik kunjungan atau posyandu tempat ibu terdaftar kini (riwayat).
        return KunjunganBumil::dapatDibacaOleh($user)->with([
            'ibuHamil', 'kehamilan', 'kaderPendaftaran:'.User::KOLOM_PUBLIK, 'kaderPengukur:'.User::KOLOM_PUBLIK,
            'kaderPencatat:'.User::KOLOM_PUBLIK, 'nakesTindakan:'.User::KOLOM_PUBLIK, 'kaderPenyuluh:'.User::KOLOM_PUBLIK,
            'jadwalPosyandu' => fn ($q) => $q->withoutGlobalScope('posyandu_tenant')->with('posyandu'),
        ])->findOrFail($id);
    }

    private function checkRoleAccess($kunjungan, $user, int $meja): bool
    {
        // Semua langkah (ukur, catat, tindakan, edukasi) lewat sini.
        $kunjungan->pastikanBukanMangkir();

        $userRole = $user->role;
        $isPastVisit = ! \Carbon\Carbon::parse($kunjungan->jadwalPosyandu->tanggal_sesi)->isToday();
        $isSweeping = $kunjungan->jenis_kunjungan === 'kunjungan_rumah';

        $isLocked = false;
        if (! $isSweeping) {
            $isLocked = $isPastVisit;
        } else {
            if ($kunjungan->status_pelayanan === 'selesai' && $kunjungan->tanggal_anc) {
                $isLocked = ! \Carbon\Carbon::parse($kunjungan->tanggal_anc)->isToday();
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
     * Langkah 1: Check In Ibu Hamil
     */
    public function checkInBumil(IbuHamil $bumil, int $userId): array
    {
        $session = JadwalPosyandu::sesiCheckInHariIni($bumil->posyandu_id);

        if (! $bumil->kehamilanAktif) {
            throw new \Exception('Gagal Mendaftar: Ibu hamil ini tidak memiliki status kehamilan aktif. Silakan tambahkan riwayat kehamilan baru terlebih dahulu.', 422);
        }

        $cekKunjungan = KunjunganBumil::where('ibu_hamil_id', $bumil->id)
            ->where('jadwal_posyandu_id', $session->id)
            ->first();

        if ($cekKunjungan) {
            throw new \Exception('Ibu hamil ini sudah tercatat hadir di sesi ini.', 422);
        }

        try {
            DB::beginTransaction();
            $kunjungan = KunjunganBumil::create([
                'ibu_hamil_id' => $bumil->id,
                'kehamilan_id' => $bumil->kehamilanAktif->id,
                'jadwal_posyandu_id' => $session->id,
                'tanggal_anc' => $session->tanggal_sesi,
                'status_pelayanan' => 'antri_meja_2',
                'jenis_kunjungan' => 'posyandu',
                'kader_pendaftaran_id' => $userId,
            ]);
            DB::commit();

            return [
                'message' => 'Kehadiran ibu hamil berhasil dicatat.',
                'data' => $kunjungan,
            ];
        } catch (UniqueConstraintViolationException $e) {
            // Dua check-in bersamaan untuk sesi yang sama (dicegah index unik).
            DB::rollBack();
            throw new \Exception('Ibu hamil ini sudah tercatat hadir di sesi ini.', 422);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Langkah 2: Pengukuran Antropometri
     */
    public function ukurBumil(KunjunganBumil $kunjungan, array $data, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 2);

        if ($isLocked) {
            $pesan = 'Revisi historis data berhasil disimpan oleh Bidan.';
        } else {
            if ($kunjungan->status_pelayanan === 'antri_meja_2') {
                $kunjungan->status_pelayanan = 'antri_meja_3';
                $pesan = 'Pengukuran disimpan. Arahkan ibu hamil ke Langkah 3.';
            } else {
                $pesan = 'Revisi data pengukuran berhasil disimpan.';
            }
        }


        try {
            DB::beginTransaction();

            $kunjungan->berat = $data['berat'];
            $kunjungan->tinggi = $data['tinggi'];
            $kunjungan->lila = $data['lila'];
            // MT bumil KEK hanya untuk LILA < 23,5 cm: revisi LILA ke >= 23,5 membatalkan centangnya.
            if ($kunjungan->lila !== null && (float) $kunjungan->lila >= 23.5 && $kunjungan->mt_bumil_kek) {
                $kunjungan->mt_bumil_kek = false;
            }
            $kunjungan->kader_pengukur_id = $user->id;

            $kunjungan->save();

            if (isset($data['tinggi']) && $data['tinggi'] !== null) {
                $kunjungan->ibuHamil->update(['tinggi_badan' => $data['tinggi']]);
            }

            DB::commit();

            return [
                'message' => $pesan,
                'data' => $kunjungan,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Langkah 3: Pencatatan Buku KIA
     */
    public function catatBukuKia(KunjunganBumil $kunjungan, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 3);

        if ($isLocked) {
            $pesan = 'Revisi data pencatatan historis berhasil disimpan.';
        } else {
            if ($kunjungan->jenis_kunjungan !== 'kunjungan_rumah' && in_array($kunjungan->status_pelayanan, ['antri_meja_2'])) {
                throw new \Exception('Akses ditolak. Ibu Hamil belum melewati Langkah 2 atau tidak sedang dalam antrean Langkah 3.', 422);
            }
            $pesan = 'Pencatatan Buku KIA selesai. Ibu Hamil masuk antrean Langkah 4.';
        }


        try {
            DB::beginTransaction();
            $kunjungan->kader_pencatat_id = $user->id;

            if ($kunjungan->status_pelayanan === 'antri_meja_3') {
                $kunjungan->status_pelayanan = 'antri_meja_4';
            }

            $kunjungan->save();
            DB::commit();

            return [
                'message' => $pesan,
                'data' => $kunjungan,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Langkah 4: Tindakan Medis Nakes
     */
    public function tindakanMedis(KunjunganBumil $kunjungan, array $data, $user): array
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
                $pesan = 'Pemeriksaan ANC tersimpan. Arahkan ibu hamil ke Langkah 5 untuk edukasi.';
            } else {
                $pesan = 'Revisi data pemeriksaan ANC berhasil disimpan.';
            }
        }


        try {
            DB::beginTransaction();
            $kunjungan->fill($data);
            $kunjungan->nakes_tindakan_id = $user->id;
            $kunjungan->save();
            DB::commit();

            return [
                'message' => $pesan,
                'data' => $kunjungan,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Langkah 5: Edukasi Bumil
     */
    public function edukasiBumil(KunjunganBumil $kunjungan, array $data, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 5);

        if ($isLocked) {
            $pesan = 'Revisi edukasi historis berhasil disimpan.';
        } else {
            if ($kunjungan->jenis_kunjungan !== 'kunjungan_rumah' && in_array($kunjungan->status_pelayanan, ['antri_meja_2', 'antri_meja_3', 'antri_meja_4'])) {
                throw new \Exception('Akses ditolak. Pasien belum melewati Langkah 4.', 422);
            }

            if ($kunjungan->status_pelayanan === 'antri_meja_5') {
                $kunjungan->status_pelayanan = 'selesai';
                $pesan = 'Pelayanan Langkah 5 selesai. Seluruh rangkaian Posyandu Ibu Hamil telah tuntas.';
            } else {
                $pesan = 'Revisi data edukasi hari ini berhasil disimpan.';
            }
        }


        try {
            DB::beginTransaction();

            $isKek = $kunjungan->lila > 0 && $kunjungan->lila < 23.5;

            $kunjungan->fill($data);
            $kunjungan->mt_bumil_kek = $isKek ? ($data['mt_bumil_kek'] ?? false) : false;
            $kunjungan->kader_penyuluh_id = $user->id;

            $kunjungan->save();
            DB::commit();

            return [
                'message' => $pesan,
                'data' => $kunjungan,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
