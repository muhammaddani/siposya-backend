<?php

namespace Database\Seeders;

use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalPosyanduSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $posyanduList = Posyandu::all();
        
        $admin = User::where('role', 'admin')->first();
        $kepalaPuskesmas = User::where('role', 'kepala_puskesmas')->first();
        $koordImunisasi = User::where('role', 'koordinator_imunisasi')->first();
        $koordGizi = User::where('role', 'koordinator_gizi')->first();

        // Ambil pool petugas keliling
        $nakesList = User::where('role', 'nakes')->get();
        $giziList = User::where('role', 'petugas_gizi')->get();

        $posyanduIndex = 0;
        foreach ($posyanduList as $posyandu) {
            
            // Ambil bidan yang terikat dengan posyandu ini (bisa merangkap di posyandu lain)
            $bidanLocal = $posyandu->users()->where('role', 'bidan')->first();

            // Slot: 0 = Sabtu Mg 2, 1 = Minggu Mg 2, 2 = Sabtu Mg 3, 3 = Minggu Mg 3
            $slot = $posyanduIndex % 4;
            $isWeek3 = ($slot >= 2);
            $isSunday = ($slot % 2 !== 0);

            $getJadwalDate = function ($dateBase) use ($isWeek3, $isSunday) {
                $d = $dateBase->copy()->startOfMonth();
                if ($isSunday) {
                    $d->modify('first sunday of this month');
                } else {
                    $d->modify('first saturday of this month');
                }
                // 'first' itu minggu ke-1, tambah 1 minggu = Mg 2, tambah 2 minggu = Mg 3
                $d->addWeeks($isWeek3 ? 2 : 1);
                return $d;
            };

            // Monitoring MPASI boleh di bulan mana pun dalam triwulan; data dummy memvariasikan
            // bulannya per posyandu (bulan ke-1, ke-2, atau ke-3 triwulan).
            $bulanMpasiKe = $posyanduIndex % 3;
            $bulanMpasi = fn (int $bulan) => ($bulan - 1) % 3 === $bulanMpasiKe;

            $posyanduIndex++;

            // 1. Jadwal Histori 60 bulan (5 tahun) ke belakang
            for ($i = 60; $i >= 1; $i--) {
                $tglSesi = $getJadwalDate($now->copy()->subMonthsNoOverflow($i));
                $bulanSesi = (int) $tglSesi->format('n');

                $jadwalLama = JadwalPosyandu::create([
                    'posyandu_id' => $posyandu->id,
                    'tanggal_sesi' => $tglSesi->format('Y-m-d'),
                    'waktu_buka' => $tglSesi->copy()->setTime(8, 0, 0),
                    'waktu_tutup' => $tglSesi->copy()->setTime(12, 0, 0),
                    'status' => 'selesai',
                    'status_acc' => 'disetujui',
                    'dijadwalkan_oleh' => $koordImunisasi->id,
                    'acc_oleh' => $kepalaPuskesmas->id,
                    'dibuka_oleh' => $bidanLocal->id,
                    'ditutup_oleh' => $bidanLocal->id,
                ]);

                // Pilih 1 Nakes secara acak dari pool untuk ditugaskan ke jadwal ini
                $randomNakes = $nakesList->random();
                $jadwalLama->petugas()->attach([$randomNakes->id]);

                // Satu jadwal MPASI per triwulan, di bulan pilihan posyandu ini.
                if ($bulanMpasi($bulanSesi)) {
                    $jadwalMpasiBulanIni = JadwalMonitoringMpasi::create([
                        'jadwal_posyandu_id' => $jadwalLama->id,
                        'status_acc' => 'disetujui',
                        'dijadwalkan_oleh' => $koordGizi->id,
                        'acc_oleh' => $kepalaPuskesmas->id,
                    ]);

                    $randomGizi = $giziList->random();
                    DB::table('jadwal_mpasi_petugas')->insert([
                        'jadwal_mpasi_id' => $jadwalMpasiBulanIni->id,
                        'user_id' => $randomGizi->id,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }

            // 2. Jadwal Bulan Depan (Menunggu Persetujuan)
            $tglSesiNextMonth = $getJadwalDate($now->copy()->addMonthNoOverflow());
            $jadwalDepan = JadwalPosyandu::create([
                'posyandu_id' => $posyandu->id,
                'tanggal_sesi' => $tglSesiNextMonth->format('Y-m-d'),
                'waktu_buka' => $tglSesiNextMonth->copy()->setTime(8, 0, 0),
                'waktu_tutup' => null,
                'status' => 'terjadwal',
                'status_acc' => 'menunggu',
                'dijadwalkan_oleh' => $koordImunisasi->id,
            ]);
            $jadwalDepan->petugas()->attach([$nakesList->random()->id]);

            // 3. Jadwal Bulan Ini (Aktif / Hari Ini)
            $tglSesiThisMonth = $getJadwalDate($now->copy());
            $isToday = $tglSesiThisMonth->isToday();
            $isPast = $tglSesiThisMonth->isPast() && ! $isToday;

            $statusBulanIni = 'terjadwal';
            $waktuBukaBulanIni = null;
            $waktuTutupBulanIni = null;
            $dibukaOlehBulanIni = null;
            $ditutupOlehBulanIni = null;

            if ($isToday) {
                $statusBulanIni = 'aktif';
                $waktuBukaBulanIni = $tglSesiThisMonth->copy()->setTime(8, 0, 0);
                $dibukaOlehBulanIni = $bidanLocal->id;
            } elseif ($isPast) {
                $statusBulanIni = 'selesai';
                $waktuBukaBulanIni = $tglSesiThisMonth->copy()->setTime(8, 0, 0);
                $waktuTutupBulanIni = $tglSesiThisMonth->copy()->setTime(12, 0, 0);
                $dibukaOlehBulanIni = $bidanLocal->id;
                $ditutupOlehBulanIni = $bidanLocal->id;
            }

            $jadwalHariIni = JadwalPosyandu::create([
                'posyandu_id' => $posyandu->id,
                'tanggal_sesi' => $tglSesiThisMonth->format('Y-m-d'),
                'waktu_buka' => $waktuBukaBulanIni,
                'waktu_tutup' => $waktuTutupBulanIni,
                'status' => $statusBulanIni,
                'status_acc' => 'disetujui',
                'dijadwalkan_oleh' => $koordImunisasi->id,
                'acc_oleh' => $kepalaPuskesmas->id,
                'dibuka_oleh' => $dibukaOlehBulanIni,
                'ditutup_oleh' => $ditutupOlehBulanIni,
            ]);
            $jadwalHariIni->petugas()->attach([$nakesList->random()->id]);
            
            // Cek MPASI bulan ini
            $bulanIni = (int) $tglSesiThisMonth->format('n');
            if ($bulanMpasi($bulanIni)) {
                 $jadwalMpasi = JadwalMonitoringMpasi::create([
                    'jadwal_posyandu_id' => $jadwalHariIni->id,
                    'status_acc' => 'disetujui',
                    'dijadwalkan_oleh' => $koordGizi->id,
                    'acc_oleh' => $kepalaPuskesmas->id,
                ]);
                DB::table('jadwal_mpasi_petugas')->insert([
                    'jadwal_mpasi_id' => $jadwalMpasi->id,
                    'user_id' => $giziList->random()->id,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }
}
