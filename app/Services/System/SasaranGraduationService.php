<?php

namespace App\Services\System;

use App\Models\Balita;
use App\Models\Kehamilan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SasaranGraduationService
{
    /**
     * Jalankan seluruh proses Pensiun/Kelulusan sasaran
     */
    public function executeGraduation()
    {
        Log::info('SasaranGraduationService: Memulai proses pensiun sasaran otomatis.');

        $this->graduateBalita();
        $this->autoCloseKehamilan();

        Log::info('SasaranGraduationService: Proses selesai.');
    }

    /**
     * Soft Delete Balita yang usianya > 72 bulan (6 Tahun).
     * CATATAN PENTING: Batas usia Balita secara klinis adalah 60 bulan.
     * Angka 72 bulan di sini adalah KESENGAJAAN sebagai batas toleransi 1 tahun (Masa Anak Pra-Sekolah / APRAS).
     * Toleransi ini berguna untuk:
     * 1. Kebutuhan penarikan laporan retrospektif tahunan.
     * 2. Pemberian Vitamin A / Obat Cacing yang kadang masih menjangkau usia 6 tahun.
     * 3. Transisi data ke sistem UKS (Usaha Kesehatan Sekolah).
     * Anak usia 60-71 bulan akan tetap ada di database, tetapi otomatis disaring (exclude) oleh Dashboard (S balita memakai batas 60 bulan).
     */
    private function graduateBalita()
    {
        $batasLulus = Carbon::now()->subMonths(72)->startOfMonth();

        $balitaLulus = Balita::where('tgl_lahir', '<', $batasLulus)->get();

        $count = 0;
        foreach ($balitaLulus as $balita) {
            $balita->delete(); // Soft Delete
            $count++;
        }

        if ($count > 0) {
            Log::info("SasaranGraduationService: Berhasil meluluskan (soft delete) {$count} balita yang melewati batas usia 60 bulan.");
        }
    }

    /**
     * Tutup otomatis Kehamilan yang melewati 12 bulan (Safety Net).
     * Jika Bidan mengabaikan peringatan merah di dasbor sampai usia kehamilan > 12 bulan,
     * sistem akan menutupnya secara sepihak untuk mencegah "Zombie Kehamilan".
     *
     * Hasil kehamilan tidak diketahui (bisa pindah domisili, melahirkan di luar wilayah, dll.),
     * sehingga statusnya 'lost_to_follow_up', bukan 'selesai'. Status ini tidak dihitung sebagai
     * persalinan dan tidak masuk sasaran nifas. tanggal_selesai = tanggal sistem menutup.
     */
    private function autoCloseKehamilan()
    {
        $batasWaktu = Carbon::now()->subMonths(12)->startOfDay();

        $kehamilanOverdue = Kehamilan::where('status', 'aktif')
            ->where('hpht', '<', $batasWaktu)
            ->get();

        $count = 0;
        foreach ($kehamilanOverdue as $kehamilan) {
            $kehamilan->update([
                'status' => 'lost_to_follow_up',
                'tanggal_selesai' => Carbon::today(),
                'catatan' => 'Sistem: Ditutup otomatis karena usia kehamilan telah melebihi batas toleransi maksimal 12 bulan. Hasil kehamilan tidak diketahui.',
            ]);
            $count++;
        }

        if ($count > 0) {
            Log::info("SasaranGraduationService: Berhasil menutup paksa {$count} kehamilan yang melewati batas 12 bulan.");
        }
    }
}
