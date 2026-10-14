<?php

namespace App\Services;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\KunjunganNifas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class JadwalPosyanduService
{
    public function getJadwalPosyandu($user)
    {
        $query = JadwalPosyandu::with(['posyandu.users', 'dijadwalkanOleh', 'petugas', 'accOleh', 'jadwalMonitoringMpasi.petugas'])
            ->orderBy('tanggal_sesi', 'desc');

        if ($user->isClinicalGlobalRole()) {
            $query->where('status_acc', 'disetujui'); // Nakes dan Petugas Gizi hanya melihat yang disetujui
            $query->where(function ($q) use ($user) {
                $q->whereHas('petugas', function ($q2) use ($user) {
                    $q2->where('users.id', $user->id);
                })->orWhereHas('jadwalMonitoringMpasi.petugas', function ($q3) use ($user) {
                    $q3->where('users.id', $user->id);
                });
            });
        } elseif ($user->isLocalRole()) {
            $query->where('status_acc', 'disetujui'); // Kader & Bidan hanya melihat yang sudah fix
        }

        return $query->get();
    }

    public function getCurrentJadwalPosyandu($user)
    {
        $query = JadwalPosyandu::with('posyandu')
            ->where(function ($q) {
                $q->whereIn('status', ['terjadwal', 'aktif'])
                  ->orWhere(function ($q2) {
                      $q2->where('status', 'selesai')
                         ->whereDate('tanggal_sesi', Carbon::today());
                  });
            })
            ->where('status_acc', 'disetujui'); // Mencegah sesi yang belum disetujui tampil di Dasbor Bidan

        if ($user->isClinicalGlobalRole()) {
            $query->where(function ($q) use ($user) {
                $q->whereHas('petugas', function ($q2) use ($user) {
                    $q2->where('users.id', $user->id);
                })->orWhereHas('jadwalMonitoringMpasi.petugas', function ($q3) use ($user) {
                    $q3->where('users.id', $user->id);
                });
            });
        }

        return $query->get();
    }

    public function checkBatasTahun(Carbon $tanggal)
    {
        if ($tanggal->year > now()->year + 1) {
            throw new \Exception('Jadwal tidak dapat dibuat terlalu jauh. Batas maksimal adalah tahun depan ('.(now()->year + 1).').');
        }
    }

    public function checkJadwalBulanan(int $posyanduId, Carbon $tanggal, $ignoreId = null)
    {
        $query = JadwalPosyandu::where('posyandu_id', $posyanduId)
            ->whereMonth('tanggal_sesi', $tanggal->month)
            ->whereYear('tanggal_sesi', $tanggal->year);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        $existingJadwal = $query->first();
        if ($existingJadwal) {
            $status = $existingJadwal->status_acc;
            if ($status === 'menunggu') {
                throw new \Exception('Posyandu tersebut sudah memiliki jadwal di bulan ini yang sedang MENUNGGU PERSETUJUAN. Silakan edit jadwal tersebut jika ada perubahan.');
            } elseif ($status === 'disetujui') {
                throw new \Exception('Posyandu tersebut sudah memiliki jadwal di bulan ini yang telah DISETUJUI. Anda tidak dapat membuat jadwal baru.');
            } elseif ($status === 'ditolak') {
                throw new \Exception('Jadwal untuk Posyandu di bulan ini sebelumnya telah DITOLAK. Silakan revisi (edit) jadwal yang ditolak tersebut alih-alih membuat jadwal baru.');
            }
            throw new \Exception('Posyandu tersebut sudah memiliki jadwal di bulan ini.');
        }
    }

    public function checkBentrokPetugas(array $petugas, Carbon $tanggal, $ignoreJadwalId = null)
    {
        if (empty($petugas)) {
            return;
        }

        $query = User::whereIn('id', $petugas)
            ->whereHas('jadwalPosyandus', function ($q) use ($tanggal, $ignoreJadwalId) {
                $q->whereDate('tanggal_sesi', $tanggal->format('Y-m-d'));
                if ($ignoreJadwalId) {
                    $q->where('jadwal_posyandus.id', '!=', $ignoreJadwalId);
                }
            });

        $clashingUsers = $query->get();

        if ($clashingUsers->count() > 0) {
            $names = $clashingUsers->pluck('nama_lengkap')->implode(', ');
            throw new \Exception("Petugas berikut sudah memiliki jadwal di posyandu lain pada tanggal tersebut: {$names}");
        }
    }

    public function storeJadwal(array $data, array $petugas, $user): JadwalPosyandu
    {
        $tanggal = Carbon::parse($data['tanggal_sesi']);
        $posyanduId = $data['posyandu_id'];

        $this->checkBatasTahun($tanggal);
        $this->checkJadwalBulanan($posyanduId, $tanggal);
        $this->checkBentrokPetugas($petugas, $tanggal);

        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $posyanduId,
            'tanggal_sesi' => $tanggal,
            'dijadwalkan_oleh' => $user->id,
            'status' => 'terjadwal',
            'status_acc' => 'menunggu',
        ]);

        $jadwal->petugas()->sync($petugas);

        return $jadwal->load('posyandu', 'dijadwalkanOleh', 'petugas');
    }

    public function updateJadwal(JadwalPosyandu $jadwal, array $data, array $petugas, $user): JadwalPosyandu
    {
        if ($jadwal->status !== 'terjadwal') {
            throw new \Exception('Tidak dapat mengubah jadwal yang sudah aktif atau selesai.');
        }
        
        if ($jadwal->status_acc === 'disetujui') {
            throw new \Exception('Tidak dapat mengubah jadwal yang telah disetujui oleh Kepala Puskesmas.');
        }

        $status_acc = $jadwal->status_acc;
        if ($user->role === 'koordinator_imunisasi') {
            $status_acc = 'menunggu';
        }

        $tanggal = Carbon::parse($data['tanggal_sesi']);
        $posyanduId = $data['posyandu_id'];

        $this->checkBatasTahun($tanggal);
        $this->checkJadwalBulanan($posyanduId, $tanggal, $jadwal->id);
        $this->checkBentrokPetugas($petugas, $tanggal, $jadwal->id);

        $tanggalBerubah = false;
        if (Carbon::parse($jadwal->tanggal_sesi)->format('Y-m-d') !== $tanggal->format('Y-m-d')) {
            $tanggalBerubah = true;
        }

        if ($tanggalBerubah && $jadwal->jadwalMonitoringMpasi) {
            JadwalMonitoringMpasi::pastikanBulanMonitoring($tanggal, 'Jadwal ini sudah memiliki jadwal MPASI. Hapus jadwal MPASI terlebih dahulu atau pilih tanggal lain.');
        }

        $jadwal->update([
            'posyandu_id' => $posyanduId,
            'tanggal_sesi' => $tanggal,
            'status_acc' => $status_acc,
        ]);

        if ($tanggalBerubah) {
            JadwalMonitoringMpasi::where('jadwal_posyandu_id', $jadwal->id)->update([
                'status_acc' => 'menunggu',
                'alasan_penolakan' => null,
            ]);
        }

        $jadwal->petugas()->sync($petugas);

        return $jadwal->load('posyandu', 'dijadwalkanOleh', 'petugas');
    }

    public function deleteJadwal(JadwalPosyandu $jadwal): void
    {
        if ($jadwal->status !== 'terjadwal') {
            throw new \Exception('Tidak dapat menghapus jadwal yang sudah aktif atau selesai.');
        }

        if ($jadwal->status_acc === 'disetujui') {
            throw new \Exception('Tidak dapat menghapus jadwal yang telah disetujui oleh Kepala Puskesmas.');
        }

        // Hapus jadwal MPASI yang terikat (Orphan prevention)
        if ($jadwal->jadwalMonitoringMpasi) {
            $jadwal->jadwalMonitoringMpasi->delete();
        }

        $jadwal->delete();
    }

    public function approveJadwal(JadwalPosyandu $jadwal, string $statusAcc, ?string $alasanPenolakan, $user): JadwalPosyandu
    {
        if ($jadwal->status !== 'terjadwal') {
            throw new \Exception('Hanya jadwal dengan status terjadwal yang dapat di-ACC.');
        }

        if ($statusAcc === 'ditolak' && empty($alasanPenolakan)) {
            throw new \Exception('Alasan penolakan wajib diisi jika jadwal ditolak.');
        }

        if ($statusAcc === 'disetujui') {
            if ($jadwal->petugas()->count() === 0) {
                throw new \Exception('Jadwal belum memiliki Petugas (Nakes) yang ditugaskan. Jadwal tidak dapat disetujui.');
            }

            $existingApproved = JadwalPosyandu::where('posyandu_id', $jadwal->posyandu_id)
                ->whereMonth('tanggal_sesi', Carbon::parse($jadwal->tanggal_sesi)->month)
                ->whereYear('tanggal_sesi', Carbon::parse($jadwal->tanggal_sesi)->year)
                ->where('status_acc', 'disetujui')
                ->where('id', '!=', $jadwal->id)
                ->first();

            if ($existingApproved) {
                throw new \Exception('Sudah ada jadwal lain yang DISETUJUI untuk Posyandu ini di bulan yang sama. Anda tidak dapat menyetujui jadwal ganda.');
            }
        }

        $jadwal->update([
            'status_acc' => $statusAcc,
            'acc_oleh' => $user->id,
            'alasan_penolakan' => $statusAcc === 'ditolak' ? $alasanPenolakan : null,
        ]);

        if ($statusAcc === 'ditolak') {
            JadwalMonitoringMpasi::where('jadwal_posyandu_id', $jadwal->id)
                ->where('status_acc', '!=', 'ditolak')
                ->update([
                    'status_acc' => 'ditolak',
                    'acc_oleh' => $user->id,
                    'alasan_penolakan' => 'Otomatis ditolak karena Jadwal Induk Posyandu ditolak oleh Kepala Puskesmas.',
                ]);
        }

        return $jadwal->load('posyandu', 'accOleh');
    }

    public function startSesi(int $posyanduId, $user): JadwalPosyandu
    {
        if ($user->role !== 'kepala_puskesmas' && ! $user->posyandus->contains($posyanduId)) {
            $sessionCheck = JadwalPosyandu::where('posyandu_id', $posyanduId)
                ->whereDate('tanggal_sesi', Carbon::today())
                ->first();

            $isAssigned = $sessionCheck ? $sessionCheck->petugas->contains($user->id) : false;

            if (! $isAssigned) {
                throw new \Exception('Anda tidak memiliki akses ke Posyandu ini.');
            }
        }

        $session = JadwalPosyandu::where('posyandu_id', $posyanduId)
            ->whereDate('tanggal_sesi', Carbon::today())
            ->first();

        if (! $session) {
            throw new \Exception('Tidak ada jadwal Posyandu untuk hari ini.', 404);
        }

        if ($session->status_acc !== 'disetujui') {
            throw new \Exception('Sesi tidak dapat dibuka karena jadwal belum disetujui (ACC) oleh Kepala Puskesmas.', 403);
        }

        if ($session->status === 'aktif') {
            throw new \Exception('Sesi untuk Posyandu ini sudah aktif.', 400);
        }

        if ($session->status === 'selesai') {
            DB::beginTransaction();
            try {
                $this->restoreMangkir($session);

                $session->update([
                    'status' => 'aktif',
                    'waktu_tutup' => null,
                    'ditutup_oleh' => null,
                ]);
                DB::commit();

                return $session;
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        }

        $session->update([
            'status' => 'aktif',
            'waktu_buka' => Carbon::now(),
            'dibuka_oleh' => $user->id,
        ]);

        return $session;
    }

    public function closeSesi(int $posyanduId, bool $force, $user): JadwalPosyandu
    {
        if ($user->role !== 'kepala_puskesmas' && ! $user->posyandus->contains($posyanduId)) {
            $sessionCheck = JadwalPosyandu::where('posyandu_id', $posyanduId)
                ->where('status', 'aktif')
                ->first();

            $isAssigned = $sessionCheck ? $sessionCheck->petugas->contains($user->id) : false;

            if (! $isAssigned) {
                throw new \Exception('Anda tidak memiliki akses ke Posyandu ini.', 403);
            }
        }

        $session = JadwalPosyandu::where('posyandu_id', $posyanduId)
            ->where('status', 'aktif')
            ->first();

        if (! $session) {
            throw new \Exception('Tidak ada sesi aktif untuk ditutup.', 404);
        }

        $activeBalita = KunjunganBalita::where('jadwal_posyandu_id', $session->id)
            ->whereNotIn('status_pelayanan', ['selesai', 'mangkir'])->count();

        $activeBumil = KunjunganBumil::where('jadwal_posyandu_id', $session->id)
            ->whereNotIn('status_pelayanan', ['selesai', 'mangkir'])->count();

        $activeNifas = KunjunganNifas::where('jadwal_posyandu_id', $session->id)
            ->whereNotIn('status_pelayanan', ['selesai', 'mangkir'])->count();

        $totalActive = $activeBalita + $activeBumil + $activeNifas;

        if ($totalActive > 0 && ! $force) {
            throw new \Exception(json_encode([
                'active_visits' => $totalActive,
                'message' => "Terdapat {$totalActive} sasaran yang masih menggantung.\n\nJika Anda memaksa tutup sesi, seluruh sasaran yang belum selesai akan dialihkan menjadi daftar Kunjungan Rumah (Sweeping).\n\nLanjutkan tutup sesi?",
            ]), 409);
        }

        DB::beginTransaction();
        try {
            if ($totalActive > 0 && $force) {
                KunjunganBalita::where('jadwal_posyandu_id', $session->id)
                    ->whereNotIn('status_pelayanan', ['selesai', 'mangkir'])
                    ->update([
                        'status_pelayanan' => 'mangkir',
                        'jenis_kunjungan' => null,
                    ]);

                KunjunganBumil::where('jadwal_posyandu_id', $session->id)
                    ->whereNotIn('status_pelayanan', ['selesai', 'mangkir'])
                    ->update([
                        'status_pelayanan' => 'mangkir',
                        'jenis_kunjungan' => null,
                    ]);

                KunjunganNifas::where('jadwal_posyandu_id', $session->id)
                    ->whereNotIn('status_pelayanan', ['selesai', 'mangkir'])
                    ->update([
                        'status_pelayanan' => 'mangkir',
                        'jenis_kunjungan' => null,
                    ]);
            }

            $this->autoGenerateMangkir($session);

            $session->update([
                'status' => 'selesai',
                'waktu_tutup' => Carbon::now(),
                'ditutup_oleh' => $user->id,
            ]);

            DB::commit();

            return $session;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function autoCloseAllActiveSessions()
    {
        $jadwals = JadwalPosyandu::where('status', 'aktif')
            ->where('tanggal_sesi', '<=', Carbon::now()->toDateString())
            ->get();

        foreach ($jadwals as $session) {
            DB::beginTransaction();
            try {
                $balitas = KunjunganBalita::where('jadwal_posyandu_id', $session->id)
                    ->whereNotIn('status_pelayanan', ['selesai', 'mangkir'])
                    ->get();
                foreach ($balitas as $k) {
                    $k->update([
                        'status_pelayanan' => 'mangkir',
                        'jenis_kunjungan' => null,
                    ]);
                }

                $bumils = KunjunganBumil::where('jadwal_posyandu_id', $session->id)
                    ->whereNotIn('status_pelayanan', ['selesai', 'mangkir'])
                    ->get();
                foreach ($bumils as $k) {
                    $k->update([
                        'status_pelayanan' => 'mangkir',
                        'jenis_kunjungan' => null,
                    ]);
                }

                $nifas = KunjunganNifas::where('jadwal_posyandu_id', $session->id)
                    ->whereNotIn('status_pelayanan', ['selesai', 'mangkir'])
                    ->get();
                foreach ($nifas as $k) {
                    $k->update([
                        'status_pelayanan' => 'mangkir',
                        'jenis_kunjungan' => null,
                    ]);
                }

                $this->autoGenerateMangkir($session);

                $session->update([
                    'status' => 'selesai',
                    'waktu_tutup' => Carbon::now(),
                    'ditutup_oleh' => null,
                ]);

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Auto close session failed for Jadwal ID: '.$session->id.'. Error: '.$e->getMessage());
            }
        }
    }

    public function autoCloseHangingSweeping()
    {
        // Antisipasi delay eksekusi cron (misal jalan 00:01), tarik mundur 2 jam
        $targetDate = Carbon::now()->subHours(2);
        $targetMonth = $targetDate->month;
        $targetYear = $targetDate->year;

        DB::beginTransaction();
        try {
            // Balita
            $balitas = KunjunganBalita::where('jenis_kunjungan', 'kunjungan_rumah')
                ->whereNotIn('status_pelayanan', ['selesai'])
                ->whereMonth('tgl_kunjungan', $targetMonth)
                ->whereYear('tgl_kunjungan', $targetYear)
                ->get();
            
            foreach ($balitas as $k) {
                if (empty($k->kader_pengukur_id)) {
                    $k->update(['status_pelayanan' => 'mangkir', 'jenis_kunjungan' => null]);
                } else {
                    $k->update(['status_pelayanan' => 'selesai']);
                }
            }

            // Bumil
            $bumils = KunjunganBumil::where('jenis_kunjungan', 'kunjungan_rumah')
                ->whereNotIn('status_pelayanan', ['selesai'])
                ->whereMonth('tanggal_anc', $targetMonth)
                ->whereYear('tanggal_anc', $targetYear)
                ->get();
            
            foreach ($bumils as $k) {
                if (empty($k->kader_pengukur_id)) {
                    $k->update(['status_pelayanan' => 'mangkir', 'jenis_kunjungan' => null]);
                } else {
                    $k->update(['status_pelayanan' => 'selesai']);
                }
            }

            // Nifas
            $nifas = KunjunganNifas::where('jenis_kunjungan', 'kunjungan_rumah')
                ->whereNotIn('status_pelayanan', ['selesai'])
                ->whereMonth('tanggal_kunjungan', $targetMonth)
                ->whereYear('tanggal_kunjungan', $targetYear)
                ->get();
            
            foreach ($nifas as $k) {
                if (empty($k->kader_pengukur_id)) {
                    $k->update(['status_pelayanan' => 'mangkir', 'jenis_kunjungan' => null]);
                } else {
                    $k->update(['status_pelayanan' => 'selesai']);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Auto close hanging sweeping failed. Error: '.$e->getMessage());
        }
    }

    private function autoGenerateMangkir($session)
    {
        $balitaAbsen = Balita::where('posyandu_id', $session->posyandu_id)
            ->whereDoesntHave('kunjungans', function ($q) use ($session) {
                $q->where('jadwal_posyandu_id', $session->id);
            })
            ->where('tgl_lahir', '>', Balita::batasLahirSasaran($session->tanggal_sesi))
            ->get();

        foreach ($balitaAbsen as $balita) {
            KunjunganBalita::create([
                'balita_id' => $balita->id,
                'jadwal_posyandu_id' => $session->id,
                'tgl_kunjungan' => $session->tanggal_sesi,
                'status_pelayanan' => 'mangkir',
                'jenis_kunjungan' => null,
            ]);
        }

        $bumilAbsen = IbuHamil::where('posyandu_id', $session->posyandu_id)
            ->whereDoesntHave('kunjungans', function ($q) use ($session) {
                $q->where('jadwal_posyandu_id', $session->id);
            })
            ->whereHas('kehamilans', function ($q) use ($session) {
                $q->where('hpht', '<=', $session->tanggal_sesi)
                  ->where(function ($q2) use ($session) {
                      $q2->where('status', 'aktif')
                         ->orWhere(function ($q3) use ($session) {
                             $q3->where('status', 'selesai')
                                ->where('tanggal_selesai', '>', $session->tanggal_sesi);
                         });
                  });
            })
            ->with(['kehamilans' => function ($q) use ($session) {
                $q->where('hpht', '<=', $session->tanggal_sesi)
                  ->where(function ($q2) use ($session) {
                      $q2->where('status', 'aktif')
                         ->orWhere(function ($q3) use ($session) {
                             $q3->where('status', 'selesai')
                                ->where('tanggal_selesai', '>', $session->tanggal_sesi);
                         });
                  });
            }])
            ->get();

        foreach ($bumilAbsen as $bumil) {
            $kehamilanBumil = $bumil->kehamilans->first();
            if ($kehamilanBumil) {
                KunjunganBumil::create([
                    'ibu_hamil_id' => $bumil->id,
                    'kehamilan_id' => $kehamilanBumil->id,
                    'jadwal_posyandu_id' => $session->id,
                    'tanggal_anc' => $session->tanggal_sesi,
                    'status_pelayanan' => 'mangkir',
                    'jenis_kunjungan' => null,
                ]);
            }
        }

        $nifasAbsen = IbuHamil::where('posyandu_id', $session->posyandu_id)
            ->whereHas('kehamilans', function ($q) use ($session) {
                $q->where('status', 'selesai')
                    ->where('tanggal_selesai', '>=', Carbon::parse($session->tanggal_sesi)->subDays(42))
                    ->where('tanggal_selesai', '<=', $session->tanggal_sesi)
                    ->whereDoesntHave('kunjunganNifas', function ($k) use ($session) {
                        $k->where('jadwal_posyandu_id', $session->id);
                    });
            })
            ->with(['kehamilans' => function ($q) use ($session) {
                $q->where('status', 'selesai')
                    ->where('tanggal_selesai', '>=', Carbon::parse($session->tanggal_sesi)->subDays(42))
                    ->where('tanggal_selesai', '<=', $session->tanggal_sesi);
            }])
            ->get();

        foreach ($nifasAbsen as $ibu) {
            $kehamilanNifas = $ibu->kehamilans->first();
            if ($kehamilanNifas) {
                KunjunganNifas::create([
                    'kehamilan_id' => $kehamilanNifas->id,
                    'jadwal_posyandu_id' => $session->id,
                    'tanggal_kunjungan' => $session->tanggal_sesi,
                    'status_pelayanan' => 'mangkir',
                    'jenis_kunjungan' => null,
                ]);
            }
        }
    }

    private function restoreMangkir($session)
    {
        KunjunganBalita::where('jadwal_posyandu_id', $session->id)
            ->where(function ($q) {
                $q->where('status_pelayanan', 'mangkir')
                    ->orWhere(function ($q2) {
                        $q2->where('jenis_kunjungan', 'kunjungan_rumah')
                            ->where('status_pelayanan', '!=', 'selesai');
                    });
            })
            ->whereNull('kader_pendaftaran_id')
            ->forceDelete();

        KunjunganBumil::where('jadwal_posyandu_id', $session->id)
            ->where(function ($q) {
                $q->where('status_pelayanan', 'mangkir')
                    ->orWhere(function ($q2) {
                        $q2->where('jenis_kunjungan', 'kunjungan_rumah')
                            ->where('status_pelayanan', '!=', 'selesai');
                    });
            })
            ->whereNull('kader_pendaftaran_id')
            ->forceDelete();

        KunjunganNifas::where('jadwal_posyandu_id', $session->id)
            ->where(function ($q) {
                $q->where('status_pelayanan', 'mangkir')
                    ->orWhere(function ($q2) {
                        $q2->where('jenis_kunjungan', 'kunjungan_rumah')
                            ->where('status_pelayanan', '!=', 'selesai');
                    });
            })
            ->whereNull('kader_pendaftaran_id')
            ->forceDelete();

        $models = [KunjunganBalita::class, KunjunganBumil::class, KunjunganNifas::class];

        foreach ($models as $model) {
            $partialKunjungans = $model::where('jadwal_posyandu_id', $session->id)
                ->where(function ($q) {
                    $q->where('status_pelayanan', 'mangkir')
                        ->orWhere(function ($q2) {
                            $q2->where('jenis_kunjungan', 'kunjungan_rumah')
                                ->where('status_pelayanan', '!=', 'selesai');
                        });
                })
                ->whereNotNull('kader_pendaftaran_id')
                ->get();

            foreach ($partialKunjungans as $kunjungan) {
                $status = 'antri_meja_2';

                if (! is_null($kunjungan->nakes_tindakan_id) || ! is_null($kunjungan->kader_penyuluh_id)) {
                    $status = 'antri_meja_5';
                } elseif (! is_null($kunjungan->kader_pencatat_id)) {
                    $status = 'antri_meja_4';
                } elseif (! is_null($kunjungan->kader_pengukur_id)) {
                    $status = 'antri_meja_3';
                }

                $kunjungan->update([
                    'status_pelayanan' => $status,
                    'jenis_kunjungan' => 'posyandu',
                ]);
            }
        }
    }
}
