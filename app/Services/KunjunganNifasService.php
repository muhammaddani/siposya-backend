<?php

namespace App\Services;

use App\Models\User;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Kehamilan;
use App\Models\KunjunganNifas;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class KunjunganNifasService
{
    /**
     * Check if the visit is locked for Kader/Nakes
     */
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
            if ($kunjungan->status_pelayanan === 'selesai' && $kunjungan->tanggal_kunjungan) {
                $isLocked = ! \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->isToday();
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



    public function getKunjunganById($id, $user): KunjunganNifas
    {
        // Baca: pemilik kunjungan atau posyandu tempat ibu terdaftar kini (riwayat).
        return KunjunganNifas::dapatDibacaOleh($user)->with([
            'kehamilan.ibu.posyandu',
            'kaderPendaftaran:'.User::KOLOM_PUBLIK,
            'kaderPengukur:'.User::KOLOM_PUBLIK,
            'kaderPencatat:'.User::KOLOM_PUBLIK,
            'nakesTindakan:'.User::KOLOM_PUBLIK,
            'kaderPenyuluh:'.User::KOLOM_PUBLIK,
            'jadwalPosyandu' => fn ($q) => $q->withoutGlobalScope('posyandu_tenant')->with('posyandu'),
        ])->findOrFail($id);
    }

    /**
     * LANGKAH 1: Pendaftaran / Check-in Nifas
     */
    public function checkIn(IbuHamil $bumil, int $userId): KunjunganNifas
    {
        $kehamilan = $bumil->kehamilans()->where('status', 'selesai')->latest('tanggal_selesai')->first();
        if (! $kehamilan) {
            throw new \Exception('Ibu ini belum memiliki catatan persalinan.', 422);
        }

        if (empty($kehamilan->tanggal_selesai)) {
            throw new \Exception('Tanggal persalinan belum tercatat. Harap tutup/selesaikan kehamilan secara manual terlebih dahulu.', 422);
        }

        // Satu definisi masa nifas (0-42 hari, inklusif) dengan auto-mangkir & dasbor. Dulu
        // diffInDays(now()) berupa pecahan + jam, sehingga ibu hari ke-42 ditolak lalu dicatat mangkir.
        if (! Kehamilan::whereKey($kehamilan->id)->nifasPada(Carbon::today())->exists()) {
            throw new \Exception('Masa Nifas ibu ini (42 hari pasca-salin) telah terlewati.', 422);
        }

        // Sesi posyandu hari ini yang sedang aktif
        $sesiAktif = JadwalPosyandu::sesiCheckInHariIni($bumil->posyandu_id);

        // Cek apakah sudah check-in hari ini
        $sudahCheckin = KunjunganNifas::where('kehamilan_id', $kehamilan->id)
            ->where('jadwal_posyandu_id', $sesiAktif->id)
            ->whereDate('tanggal_kunjungan', now()->toDateString())
            ->exists();

        if ($sudahCheckin) {
            throw new \Exception('Ibu Nifas ini sudah melakukan check-in hari ini.');
        }

        try {
            DB::beginTransaction();

            $kunjungan = KunjunganNifas::create([
                'kehamilan_id' => $kehamilan->id,
                'jadwal_posyandu_id' => $sesiAktif->id,
                'tanggal_kunjungan' => Carbon::parse($sesiAktif->tanggal_sesi)->toDateString(),
                'status_pelayanan' => 'antri_meja_2',
                'jenis_kunjungan' => 'posyandu',
                'kader_pendaftaran_id' => $userId,
            ]);

            DB::commit();

            return $kunjungan;
        } catch (UniqueConstraintViolationException $e) {
            // Dua check-in bersamaan untuk sesi yang sama (dicegah index unik).
            DB::rollBack();
            throw new \Exception('Ibu Nifas ini sudah melakukan check-in hari ini.', 422);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * LANGKAH 2: Penimbangan & Pengukuran
     */
    public function ukur(KunjunganNifas $kunjungan, array $data, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 2);
        $userId = $user->id;

        if ($isLocked) {
            $pesan = 'Revisi historis data berhasil disimpan.';
        } else {
            if ($kunjungan->status_pelayanan === 'antri_meja_2') {
                $pesan = 'Pengukuran disimpan. Arahkan ibu nifas ke Langkah 3.';
            } else {
                $pesan = 'Revisi data pengukuran berhasil disimpan.';
            }
        }
        try {
            DB::beginTransaction();

            $updateData = [
                'berat_badan' => $data['berat_badan'],
                'lila' => $data['lila'],
                'kader_pengukur_id' => $userId,
            ];

            if (! $isLocked && $kunjungan->status_pelayanan === 'antri_meja_2') {
                $updateData['status_pelayanan'] = 'antri_meja_3';
            }

            $kunjungan->update($updateData);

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
     * LANGKAH 3: Pencatatan Buku KIA
     */
    public function catat(KunjunganNifas $kunjungan, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 3);
        $userId = $user->id;

        if ($isLocked) {
            $pesan = 'Revisi pencatatan historis berhasil disimpan.';
        } else {
            if ($kunjungan->jenis_kunjungan !== 'kunjungan_rumah' && in_array($kunjungan->status_pelayanan, ['antri_meja_2'])) {
                throw new \Exception('Akses ditolak. Pasien belum melewati Langkah 2 atau tidak sedang dalam antrean Langkah 3.', 422);
            }

            if ($kunjungan->status_pelayanan === 'antri_meja_3') {
                $pesan = 'Pencatatan Buku KIA selesai. Arahkan ibu nifas ke Langkah 4.';
            } else {
                $pesan = 'Revisi data pencatatan KIA berhasil disimpan.';
            }
        }

        try {
            DB::beginTransaction();

            $updateData = [
                'kader_pencatat_id' => $userId,
            ];

            if (! $isLocked && $kunjungan->status_pelayanan === 'antri_meja_3') {
                $updateData['status_pelayanan'] = 'antri_meja_4';
            }

            $kunjungan->update($updateData);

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
     * LANGKAH 4: Tindakan Nakes (Tensi, Vit A, Menyusui, KB)
     */
    public function tindakan(KunjunganNifas $kunjungan, array $data, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 4);
        $userId = $user->id;

        if ($isLocked) {
            $pesan = 'Revisi medis historis berhasil disimpan.';
        } else {
            if ($kunjungan->jenis_kunjungan !== 'kunjungan_rumah' && in_array($kunjungan->status_pelayanan, ['antri_meja_2', 'antri_meja_3'])) {
                throw new \Exception('Akses ditolak. Pasien belum melewati Langkah 3.', 422);
            }

            if ($kunjungan->status_pelayanan === 'antri_meja_4') {
                $pesan = 'Tindakan medis tersimpan. Arahkan ibu nifas ke Langkah 5.';
            } else {
                $pesan = 'Revisi data tindakan medis berhasil disimpan.';
            }
        }

        try {
            DB::beginTransaction();

            $updateData = [
                'tekanan_darah' => $data['tekanan_darah'],
                'pemberian_vit_a' => $data['pemberian_vit_a'],
                'nakes_tindakan_id' => $userId,
            ];

            if (! $isLocked && $kunjungan->status_pelayanan === 'antri_meja_4') {
                $updateData['status_pelayanan'] = 'antri_meja_5';
            }

            $kunjungan->update($updateData);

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
     * LANGKAH 5: Edukasi dan Penutup
     */
    public function edukasi(KunjunganNifas $kunjungan, array $data, $user): array
    {
        $isLocked = $this->checkRoleAccess($kunjungan, $user, 5);
        $userId = $user->id;

        if ($isLocked) {
            $pesan = 'Revisi edukasi historis berhasil disimpan.';
        } else {
            if ($kunjungan->jenis_kunjungan !== 'kunjungan_rumah' && in_array($kunjungan->status_pelayanan, ['antri_meja_2', 'antri_meja_3', 'antri_meja_4'])) {
                throw new \Exception('Akses ditolak. Pasien belum melewati Langkah 4.', 422);
            }

            if ($kunjungan->status_pelayanan === 'antri_meja_5') {
                $pesan = 'Pelayanan Langkah 5 selesai. Seluruh rangkaian Posyandu Ibu Nifas telah tuntas.';
            } else {
                $pesan = 'Revisi data edukasi hari ini berhasil disimpan.';
            }
        }

        try {
            DB::beginTransaction();

            $updateData = [
                'edukasi' => $data['edukasi'],
                'menyusui' => $data['menyusui'],
                'kb_pasca_persalinan' => $data['kb_pasca_persalinan'] ?? null,
                'kader_penyuluh_id' => $userId,
            ];

            if (! $isLocked && $kunjungan->status_pelayanan === 'antri_meja_5') {
                $updateData['status_pelayanan'] = 'selesai';
            }

            $kunjungan->update($updateData);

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
