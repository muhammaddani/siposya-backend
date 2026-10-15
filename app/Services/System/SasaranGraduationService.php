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
     * Soft delete balita yang sudah 60 bulan sejak awal bulan ini (Balita::batasLahirKelulusan),
     * sehingga tidak bisa lagi menjadi sasaran sesi mana pun. Scope sistem hanya balita,
     * ibu hamil, dan nifas; anak prasekolah (60-72 bulan) tidak dilayani.
     * Laporan bulan lalu tetap utuh: query dashboard/ekspor memakai withTrashed dan
     * deleted_at > akhir bulan laporan.
     */
    private function graduateBalita()
    {
        $balitaLulus = Balita::where('tgl_lahir', '<=', Balita::batasLahirKelulusan()->toDateString())->get();

        $count = 0;
        foreach ($balitaLulus as $balita) {
            $balita->forceFill(['alasan_hapus' => 'lulus'])->save();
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
                'tanggal_selesai' => Carbon::today()->toDateString(),
                'catatan' => 'Sistem: Ditutup otomatis karena usia kehamilan telah melebihi batas toleransi maksimal 12 bulan. Hasil kehamilan tidak diketahui.',
            ]);
            $count++;
        }

        if ($count > 0) {
            Log::info("SasaranGraduationService: Berhasil menutup paksa {$count} kehamilan yang melewati batas 12 bulan.");
        }
    }
}
