<?php

namespace App\Services;

use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\User;
use Carbon\Carbon;

class JadwalMonitoringMpasiService
{
    public function getJadwalMpasi($user)
    {
        $query = JadwalMonitoringMpasi::with([
            'jadwalPosyandu.posyandu.users:'.User::KOLOM_PUBLIK,
            'dijadwalkanOleh:'.User::KOLOM_PUBLIK,
            'petugas:'.User::KOLOM_PUBLIK,
            'accOleh:'.User::KOLOM_PUBLIK,
        ])
            ->orderBy('created_at', 'desc');

        if ($user->isClinicalGlobalRole()) {
            $query->where('status_acc', 'disetujui'); // Petugas Gizi/Nakes hanya melihat yang disetujui
            $query->where(function ($q) use ($user) {
                $q->whereHas('petugas', function ($q2) use ($user) {
                    $q2->where('users.id', $user->id);
                })->orWhereHas('jadwalPosyandu.petugas', function ($q3) use ($user) {
                    $q3->where('users.id', $user->id);
                });
            });
        } elseif ($user->isLocalRole()) {
            $query->where('status_acc', 'disetujui'); // Kader & Bidan hanya melihat yang sudah fix
        }

        return $query->get();
    }

    public function storeJadwal(array $data, array $petugas, $user): JadwalMonitoringMpasi
    {
        $jadwalPosyandu = JadwalPosyandu::findOrFail($data['jadwal_posyandu_id']);

        if ($jadwalPosyandu->status === 'aktif' || $jadwalPosyandu->status === 'selesai') {
            throw new \Exception('Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang sudah aktif atau selesai.', 422);
        }

        if ($jadwalPosyandu->status_acc === 'ditolak') {
            throw new \Exception('Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang telah ditolak.', 422);
        }

        if (Carbon::parse($jadwalPosyandu->tanggal_sesi)->isBefore(Carbon::today())) {
            throw new \Exception('Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang tanggalnya sudah lewat.', 422);
        }

        JadwalMonitoringMpasi::pastikanBulanMonitoring($jadwalPosyandu->tanggal_sesi, 'Jadwal Posyandu yang dipilih bukan bulan monitoring.');

        $tanggal = $jadwalPosyandu->tanggal_sesi;

        $parsedTanggal = Carbon::parse($tanggal);
        $startOfQuarter = $parsedTanggal->copy()->startOfQuarter()->format('Y-m-d');
        $endOfQuarter = $parsedTanggal->copy()->endOfQuarter()->format('Y-m-d');
        $quarter = $parsedTanggal->quarter;
        $year = $parsedTanggal->year;

        $existingTriwulan = JadwalMonitoringMpasi::whereHas('jadwalPosyandu', function ($q) use ($jadwalPosyandu, $startOfQuarter, $endOfQuarter) {
            $q->where('posyandu_id', $jadwalPosyandu->posyandu_id)
                ->whereBetween('tanggal_sesi', [$startOfQuarter, $endOfQuarter])
                ->where('jadwal_posyandus.id', '!=', $jadwalPosyandu->id);
        })->first();

        if ($existingTriwulan) {
            $status = $existingTriwulan->status_acc;
            if ($status === 'menunggu') {
                throw new \Exception("Posyandu tersebut sudah memiliki jadwal MPASI di Triwulan $quarter Tahun $year yang sedang MENUNGGU PERSETUJUAN. Silakan edit jadwal tersebut.", 422);
            } elseif ($status === 'disetujui') {
                throw new \Exception("Posyandu tersebut sudah memiliki jadwal MPASI di Triwulan $quarter Tahun $year yang telah DISETUJUI. Anda tidak dapat membuat jadwal baru.", 422);
            } elseif ($status === 'ditolak') {
                throw new \Exception("Jadwal MPASI untuk Posyandu ini di Triwulan $quarter Tahun $year sebelumnya telah DITOLAK. Silakan revisi (edit) jadwal yang ditolak tersebut.", 422);
            }
            throw new \Exception("Posyandu tersebut sudah memiliki jadwal MPASI di Triwulan $quarter Tahun $year.", 422);
        }

        $this->checkBentrokPetugas($petugas, $tanggal);

        $jadwal = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $data['jadwal_posyandu_id'],
            'dijadwalkan_oleh' => $user->id,
            'status_acc' => 'menunggu',
        ]);

        $jadwal->petugas()->sync($petugas);

        return $jadwal->load('jadwalPosyandu', 'dijadwalkanOleh:'.User::KOLOM_PUBLIK, 'petugas:'.User::KOLOM_PUBLIK);
    }

    public function updateJadwal(JadwalMonitoringMpasi $jadwal, array $petugas, $user): JadwalMonitoringMpasi
    {
        if ($jadwal->status_acc === 'disetujui') {
            throw new \Exception('Tidak dapat mengubah jadwal MPASI yang telah disetujui.');
        }

        $status_acc = $jadwal->status_acc;
        if ($user->role === 'koordinator_gizi') {
            $status_acc = 'menunggu';
        }

        if ($jadwal->jadwalPosyandu->status === 'aktif' || $jadwal->jadwalPosyandu->status === 'selesai') {
            throw new \Exception('Tidak dapat mengubah jadwal MPASI pada jadwal Posyandu yang sudah aktif atau selesai.', 422);
        }

        if (Carbon::parse($jadwal->jadwalPosyandu->tanggal_sesi)->isBefore(Carbon::today())) {
            throw new \Exception('Tidak dapat mengubah jadwal MPASI yang tanggal pelaksanaannya sudah lewat.', 422);
        }

        $tanggal = $jadwal->jadwalPosyandu->tanggal_sesi;

        $this->checkBentrokPetugas($petugas, $tanggal, $jadwal->id);

        $jadwal->update([
            'status_acc' => $status_acc,
        ]);

        $jadwal->petugas()->sync($petugas);

        return $jadwal->load('jadwalPosyandu', 'dijadwalkanOleh:'.User::KOLOM_PUBLIK, 'petugas:'.User::KOLOM_PUBLIK);
    }

    public function deleteJadwal(JadwalMonitoringMpasi $jadwal): void
    {
        if ($jadwal->status_acc === 'disetujui') {
            throw new \Exception('Tidak dapat menghapus jadwal MPASI yang telah disetujui.');
        }

        if ($jadwal->jadwalPosyandu->status === 'aktif' || $jadwal->jadwalPosyandu->status === 'selesai') {
            throw new \Exception('Tidak dapat menghapus jadwal MPASI pada jadwal Posyandu yang sudah aktif atau selesai.');
        }

        $jadwal->delete();
    }

    public function approveJadwal(JadwalMonitoringMpasi $jadwal, string $statusAcc, ?string $alasanPenolakan, $user): JadwalMonitoringMpasi
    {
        // Sama dengan ACC jadwal posyandu: keputusan dikunci begitu sesi induk berjalan. Menolak
        // MPASI saat sesi aktif/selesai memutus input evaluasi dan hak revisi petugas gizi.
        if ($jadwal->jadwalPosyandu->status !== 'terjadwal') {
            throw new \Exception('Persetujuan jadwal MPASI tidak dapat diubah karena sesi Posyandu induknya sudah aktif atau selesai.', 422);
        }

        if ($statusAcc === 'ditolak' && empty($alasanPenolakan)) {
            throw new \Exception('Alasan penolakan wajib diisi jika jadwal ditolak.', 422);
        }

        if ($statusAcc === 'disetujui') {
            if (Carbon::parse($jadwal->jadwalPosyandu->tanggal_sesi)->isBefore(Carbon::today())) {
                throw new \Exception('Tanggal jadwal induk sudah lewat. Jadwal MPASI tidak dapat disetujui.', 422);
            }

            if ($jadwal->petugas()->count() === 0) {
                throw new \Exception('Jadwal belum memiliki Petugas (Nakes) yang ditugaskan. Jadwal tidak dapat disetujui.', 422);
            }

            if ($jadwal->jadwalPosyandu->status_acc === 'ditolak') {
                throw new \Exception('Tidak dapat menyetujui Jadwal MPASI karena Jadwal Induk Posyandu ditolak.', 422);
            }

            // Tanggal jadwal induk bisa berubah setelah jadwal MPASI dibuat.
            JadwalMonitoringMpasi::pastikanBulanMonitoring($jadwal->jadwalPosyandu->tanggal_sesi, 'Tanggal Jadwal Induk Posyandu bukan bulan monitoring.');

            $tanggal = Carbon::parse($jadwal->jadwalPosyandu->tanggal_sesi);
            $startOfQuarter = $tanggal->copy()->startOfQuarter()->format('Y-m-d');
            $endOfQuarter = $tanggal->copy()->endOfQuarter()->format('Y-m-d');
            $quarter = $tanggal->quarter;
            $year = $tanggal->year;

            $existingApproved = JadwalMonitoringMpasi::whereHas('jadwalPosyandu', function ($q) use ($jadwal, $startOfQuarter, $endOfQuarter) {
                $q->where('posyandu_id', $jadwal->jadwalPosyandu->posyandu_id)
                    ->whereBetween('tanggal_sesi', [$startOfQuarter, $endOfQuarter])
                    ->where('jadwal_posyandus.id', '!=', $jadwal->jadwal_posyandu_id);
            })->where('status_acc', 'disetujui')->where('id', '!=', $jadwal->id)->first();

            if ($existingApproved) {
                throw new \Exception("Sudah ada jadwal MPASI lain yang DISETUJUI untuk Posyandu ini di Triwulan $quarter Tahun $year. Anda tidak dapat menyetujui jadwal ganda.", 422);
            }
        }

        $jadwal->update([
            'status_acc' => $statusAcc,
            'acc_oleh' => $user->id,
            'alasan_penolakan' => $statusAcc === 'ditolak' ? $alasanPenolakan : null,
        ]);

        return $jadwal->load('jadwalPosyandu', 'accOleh:'.User::KOLOM_PUBLIK);
    }

    private function checkBentrokPetugas(array $petugas, $tanggal, $ignoreJadwalId = null)
    {
        if (empty($petugas)) {
            return;
        }

        $query = User::whereIn('id', $petugas)
            ->whereHas('jadwalMonitoringMpasis', function ($q) use ($tanggal, $ignoreJadwalId) {
                if ($ignoreJadwalId) {
                    $q->where('jadwal_monitoring_mpasis.id', '!=', $ignoreJadwalId);
                }
                $q->whereHas('jadwalPosyandu', function ($sub) use ($tanggal) {
                    $sub->whereDate('tanggal_sesi', Carbon::parse($tanggal)->format('Y-m-d'));
                });
            });

        $clashingUsers = $query->get();

        if ($clashingUsers->count() > 0) {
            $names = $clashingUsers->pluck('nama_lengkap')->implode(', ');
            throw new \Exception("Petugas berikut sudah memiliki jadwal monitoring MPASI di posyandu lain pada tanggal tersebut: {$names}", 422);
        }
    }
}
