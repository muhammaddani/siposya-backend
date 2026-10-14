<?php

namespace Database\Seeders;

use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Kehamilan;
use App\Models\KunjunganBumil;
use App\Models\KunjunganNifas;
use App\Models\Posyandu;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BumilKlinisSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $posyanduList = Posyandu::with(['users' => function ($q) {
            $q->where('role', 'kader');
        }])->get();

        foreach ($posyanduList as $posyandu) {
            $kaderList = $posyandu->users;

            $jadwalLamaList = JadwalPosyandu::with('petugas')->where('posyandu_id', $posyandu->id)->where('status', 'selesai')->orderBy('tanggal_sesi', 'asc')->get();
            $jadwalHariIni = JadwalPosyandu::with('petugas')->where('posyandu_id', $posyandu->id)->where('status', 'aktif')->first();

            // 1. Bumil Normal (Trimester 1 & 2) - 5 Bumil
            for ($i = 0; $i < 5; $i++) {
                $usiaHamilBulan = mt_rand(2, 6); // Baru hamil 2-6 bulan
                $this->createBumilAndVisits($faker, $posyandu, $jadwalLamaList, $jadwalHariIni, $kaderList, 
                    'Normal', $usiaHamilBulan, 55.0, 26.0, '120/80', false, false);
            }

            // 2. Bumil KEK (Kurang Energi Kronis) - 2 Bumil
            for ($i = 0; $i < 2; $i++) {
                $usiaHamilBulan = mt_rand(4, 8);
                $this->createBumilAndVisits($faker, $posyandu, $jadwalLamaList, $jadwalHariIni, $kaderList, 
                    'KEK', $usiaHamilBulan, 45.0, 22.0, '110/70', true, false); // LILA < 23.5 cm
            }

            // 3. Ibu Nifas (Baru melahirkan) - 3 Ibu
            for ($i = 0; $i < 3; $i++) {
                $usiaHamilBulan = mt_rand(10, 11); // Sudah lebih dari 9 bulan (sudah melahirkan sebulan lalu)
                $this->createBumilAndVisits($faker, $posyandu, $jadwalLamaList, $jadwalHariIni, $kaderList, 
                    'Nifas', $usiaHamilBulan, 52.0, 25.5, '120/80', false, true); 
            }
        }
    }

    private function createBumilAndVisits($faker, $posyandu, $jadwals, $jadwalLive, $kaderList, $tipe, $usiaHamilBulanAktif, $bAwal, $lila, $td, $isKek, $isNifas)
    {
        $now = Carbon::now();
        
        $totalKehamilan = mt_rand(1, 3);
        $hphtTerbaru = $now->copy()->subMonthsNoOverflow($usiaHamilBulanAktif);

        // created_at = HPHT kehamilan pertama (mundur 2 tahun per kehamilan): riwayat keanggotaan
        // posyandu (dan S dasbor) dimulai sejak pendaftaran, sebelum kunjungan historisnya.
        $bumil = new IbuHamil([
            'nik' => $faker->numerify('1371############'), 'no_kk' => $faker->numerify('1371############'), 
            'nama_ibu' => 'Ibu ' . $tipe . ' ' . $faker->firstNameFemale(),
            'tanggal_lahir' => $now->copy()->subYears(mt_rand(22, 35))->format('Y-m-d'), 
            'no_telp' => $faker->phoneNumber(),
            'nama_suami' => $faker->name('male'), 'nik_suami' => $faker->numerify('1371############'),
            'riwayat_penyakit' => $isKek ? 'Anemia' : '', 'alergi' => '',
            'alamat_lengkap' => $faker->address(), 'tinggi_badan' => mt_rand(150, 165) . '.0',
            'nagari_id' => $posyandu->nagari_id, 'posyandu_id' => $posyandu->id,
        ]);
        $bumil->created_at = $hphtTerbaru->copy()->subYears(($totalKehamilan - 1) * 2)->setTime(9, 0);
        $bumil->save();

        for ($k = 1; $k <= $totalKehamilan; $k++) {
            $isKehamilanAktif = ($k === $totalKehamilan);
            
            // Backdate hpht untuk kehamilan sebelumnya (mundur 2 tahun tiap kehamilan)
            $hphtSesi = $isKehamilanAktif ? $hphtTerbaru->copy() : $hphtTerbaru->copy()->subYears(($totalKehamilan - $k) * 2);

            $kehamilan = Kehamilan::create([
                'ibu_hamil_id' => $bumil->id, 
                'kehamilan_ke' => $k, 'kepemilikan_buku_kia' => 1,
                'hpht' => $hphtSesi->format('Y-m-d'), 'berat_badan_sebelum_hamil' => $bAwal,
                'lila_baseline' => $lila, 
                'status' => ($isNifas && $isKehamilanAktif) || !$isKehamilanAktif ? 'selesai' : 'aktif',
                'tanggal_selesai' => ($isNifas && $isKehamilanAktif) ? $now->copy()->subDays(mt_rand(15, 35))->format('Y-m-d') : (!$isKehamilanAktif ? $hphtSesi->copy()->addMonthsNoOverflow(9)->format('Y-m-d') : null),
                'persalinan_ke' => ($isNifas && $isKehamilanAktif) || !$isKehamilanAktif ? 1 : null, 
                'tempat_persalinan' => ($isNifas && $isKehamilanAktif) || !$isKehamilanAktif ? 'Puskesmas' : null,
            ]);

            // --- Logika untuk Kehamilan yang SEKARANG dan HISTORIS (Berinteraksi dengan JadwalPosyandu) ---
            foreach ($jadwals as $jadwalHistori) {
                $tglSesi = Carbon::parse($jadwalHistori->tanggal_sesi);
                
                // Skip jika jadwal ini terjadi sebelum ibu tersebut hamil (HPHT)
                if ($tglSesi->isBefore($hphtSesi)) {
                    continue;
                }

                // Sudah melahirkan pada/sebelum jadwal ini. Sesi di hari persalinan = nifas hari ke-0
                // (bukan ANC): kehamilan sudah tidak berlangsung pada tanggal itu (lihat berlangsungPada).
                if ($kehamilan->tanggal_selesai && $tglSesi->greaterThanOrEqualTo(Carbon::parse($kehamilan->tanggal_selesai))) {
                    // Jika masih dalam masa nifas (42 hari)
                    // Carbon 3: diffInDays bertanda. Hitung dari tanggal persalinan ke sesi (positif);
                    // versi lama selalu negatif sehingga SEMUA sesi sesudah persalinan jadi nifas.
                    if (Carbon::parse($kehamilan->tanggal_selesai)->diffInDays($tglSesi) <= 42) {
                        KunjunganNifas::create([
                            'kehamilan_id' => $kehamilan->id, 'jadwal_posyandu_id' => $jadwalHistori->id,
                            'tanggal_kunjungan' => $jadwalHistori->tanggal_sesi,
                            'jenis_kunjungan' => 'posyandu', 'status_pelayanan' => 'selesai',
                            'berat_badan' => $bAwal + 2.0, 'lila' => $lila, 'tekanan_darah' => $td,
                            'pemberian_vit_a' => true, 'menyusui' => true, 'kb_pasca_persalinan' => 'Pil',
                            
                            'kader_pendaftaran_id' => $kaderList->random()->id,
                            'kader_pengukur_id' => $kaderList->random()->id,
                            'kader_pencatat_id' => $kaderList->random()->id,
                            'nakes_tindakan_id' => $jadwalHistori->petugas->first()->id ?? null,
                            'kader_penyuluh_id' => $kaderList->random()->id,
                            'edukasi' => 'Pemulihan pasca salin baik, lanjutkan ASI eksklusif',
                        ]);
                    }
                    continue;
                }

                // Kenaikan berat menurut usia kehamilan pada sesi ini, bukan urutan sesi dalam 60 bulan
                // histori (dulu +1,2 kg per sesi sejak 5 tahun lalu, sampai 127 kg). Kira-kira 0,5 kg/bulan
                // di trimester 1 lalu 1,5 kg/bulan: sekitar 10 kg di bulan ke-9.
                $bulanHamil = (int) $hphtSesi->diffInMonths($tglSesi);
                $kenaikanBerat = min($bulanHamil, 3) * 0.5 + max($bulanHamil - 3, 0) * 1.5;

                // Kunjungan ANC Biasa
                KunjunganBumil::create([
                    'ibu_hamil_id' => $bumil->id,
                    'kehamilan_id' => $kehamilan->id, 
                    'jadwal_posyandu_id' => $jadwalHistori->id,
                    'tanggal_anc' => $jadwalHistori->tanggal_sesi, 
                    'jenis_kunjungan' => 'posyandu',
                    'status_pelayanan' => 'selesai',
                    'berat' => $bAwal + $kenaikanBerat, 'lila' => $lila, 'tekanan_darah' => $td,
                    'mt_bumil_kek' => $isKek, 'ttd_diterima' => 30, 'mbg' => $isKek ? 1 : 0,
                    'mengikuti_kelas_ibu_hamil' => mt_rand(1, 10) > 2,
                    'edukasi' => true, 'rujuk' => $isKek,
                    
                    'kader_pendaftaran_id' => $kaderList->random()->id,
                    'kader_pengukur_id' => $kaderList->random()->id,
                    'kader_pencatat_id' => $kaderList->random()->id,
                    'nakes_tindakan_id' => $jadwalHistori->petugas->first()->id ?? null,
                    'kader_penyuluh_id' => $kaderList->random()->id,
                ]);
            }
            
            // SIMULASI ANTRIAN HARI INI
            if ($jadwalLive && !$isNifas && $isKehamilanAktif) {
                $randStatus = mt_rand(1, 100);
                $statusLive = 'selesai';
                
                if ($randStatus <= 20) $statusLive = 'antri_meja_2';
                elseif ($randStatus <= 40) $statusLive = 'antri_meja_3';
                elseif ($randStatus <= 60) $statusLive = 'antri_meja_4';
                elseif ($randStatus <= 80) $statusLive = 'antri_meja_5';
                
                $kunjunganLive = KunjunganBumil::create([
                    'ibu_hamil_id' => $bumil->id,
                    'kehamilan_id' => $kehamilan->id,
                    'jadwal_posyandu_id' => $jadwalLive->id,
                    'tanggal_anc' => $jadwalLive->tanggal_sesi,
                    'jenis_kunjungan' => 'posyandu',
                    'status_pelayanan' => $statusLive,
                    'kader_pendaftaran_id' => $kaderList->random()->id,
                ]);

                if (in_array($statusLive, ['antri_meja_3', 'antri_meja_4', 'antri_meja_5', 'selesai'])) {
                    $kunjunganLive->update([
                        'berat' => $bAwal + 8.0,
                        'lila' => $lila,
                        'tekanan_darah' => $td,
                        'kader_pengukur_id' => $kaderList->random()->id,
                    ]);
                }
                if (in_array($statusLive, ['antri_meja_4', 'antri_meja_5', 'selesai'])) {
                    $kunjunganLive->update(['kader_pencatat_id' => $kaderList->random()->id]);
                }
                if (in_array($statusLive, ['antri_meja_5', 'selesai'])) {
                    $kunjunganLive->update([
                        'nakes_tindakan_id' => $jadwalLive->petugas->first()->id ?? null,
                        'mt_bumil_kek' => $isKek, 
                        'ttd_diterima' => 30
                    ]);
                }
                if ($statusLive === 'selesai') {
                    $kunjunganLive->update(['kader_penyuluh_id' => $kaderList->random()->id]);
                }
            }
        }
    }
}
