<?php

namespace App\Services;

use App\Models\User;
use App\Models\KunjunganBalita;
use App\Models\JadwalPosyandu;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class KunjunganBalitaService
{


    /**
     * Get detailed Kunjungan by ID
     */
    public function getKunjunganById(int $id, $user): KunjunganBalita
    {
        // Baca: pemilik kunjungan atau posyandu tempat balita terdaftar kini (riwayat).
        return KunjunganBalita::dapatDibacaOleh($user)->with([
            // Petugas: hanya kolom publik (nip, no HP, alamat, username tidak dikirim).
            'balita', 'kaderPendaftaran:'.User::KOLOM_PUBLIK, 'kaderPengukur:'.User::KOLOM_PUBLIK,
            'kaderPencatat:'.User::KOLOM_PUBLIK, 'nakesTindakan:'.User::KOLOM_PUBLIK, 'kaderPenyuluh:'.User::KOLOM_PUBLIK,
            'balita.nagari', 'balita.posyandu',
            'jadwalPosyandu' => fn ($q) => $q->withoutGlobalScope('posyandu_tenant')->with('posyandu'),
        ])->findOrFail($id);
    }

    private function checkRoleAccess($kunjungan, $user, int $meja): bool
    {
        // Semua langkah (ukur, catat, tindakan, edukasi) lewat sini.
        $kunjungan->pastikanBukanMangkir();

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
        $session = JadwalPosyandu::sesiCheckInHariIni($balita->posyandu_id);

        // Umur dinilai pada tanggal sesi; anak yang sudah 60 bulan belum tentu sudah diluluskan.
        if (! $balita->isSasaranPadaTanggal($session->tanggal_sesi)) {
            throw new \Exception('Gagal Mendaftar: anak sudah berusia 60 bulan atau lebih pada tanggal sesi ini, sehingga bukan lagi sasaran balita.', 422);
        }

        $cekKunjungan = KunjunganBalita::where('balita_id', $balita->id)
            ->where('jadwal_posyandu_id', $session->id)
            ->first();

        if ($cekKunjungan) {
            throw new \Exception('Balita ini sudah tercatat hadir di sesi ini.', 422);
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

            return ['data' => $kunjungan, 'message' => 'Kehadiran balita berhasil dicatat.'];
        } catch (UniqueConstraintViolationException $e) {
            // Dua check-in bersamaan untuk sesi yang sama (dicegah index unik).
            DB::rollBack();
            throw new \Exception('Balita ini sudah tercatat hadir di sesi ini.', 422);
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


        $kunjungan->tolakIsianDiLuarUmur($data, [
            'lila' => [6, null, 'LiLA hanya diukur untuk balita usia 6 bulan ke atas'],
        ]);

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


        $kunjungan->tolakIsianDiLuarUmur($data, [
            'vit_a' => [6, null, 'Vitamin A hanya untuk balita usia 6 bulan ke atas'],
            'obat_cacing' => [13, null, 'Obat cacing hanya untuk balita usia 13 bulan ke atas'],
        ]);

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


        $kunjungan->tolakIsianDiLuarUmur($data, [
            'asi_eksklusif' => [null, 24, 'ASI hanya dicatat untuk balita usia sampai 24 bulan'],
            'mpasi_mbs_prohe_sesuai' => [6, null, 'MPASI hanya untuk balita usia 6 bulan ke atas'],
        ]);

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
}
