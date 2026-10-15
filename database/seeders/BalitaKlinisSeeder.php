<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\EvaluasiMpasiBalita;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\Posyandu;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BalitaKlinisSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $posyanduList = Posyandu::with(['users' => function($q) {
            $q->where('role', 'kader');
        }])->get();

        foreach ($posyanduList as $posyandu) {
            $kaderList = $posyandu->users; // Koleksi 10 kader

            // Ambil Jadwal
            $jadwalLamaList = JadwalPosyandu::with('petugas')->where('posyandu_id', $posyandu->id)->where('status', 'selesai')->orderBy('tanggal_sesi', 'asc')->get();
            $jadwalHariIni = JadwalPosyandu::with(['petugas', 'jadwalMonitoringMpasi.petugas'])->where('posyandu_id', $posyandu->id)->where('status', 'aktif')->first();

            // GENERATE BALITA PERSONAS
            // 1. Normal (15 Anak)
            for ($i = 0; $i < 15; $i++) {
                $umurSekarang = mt_rand(6, 59); // sasaran < 60 bulan
                $bLahir = 3.1 + (mt_rand(-5, 5) / 10);
                $tLahir = 49.0 + (mt_rand(-20, 20) / 10);
                $this->createBalitaAndVisits($faker, $posyandu, $jadwalLamaList, $jadwalHariIni, $kaderList, 
                    'Normal', $umurSekarang, $bLahir, $tLahir, 0.25, 0.8, false);
            }

            // 2. Stunting (4 Anak)
            for ($i = 0; $i < 4; $i++) {
                $umurSekarang = mt_rand(24, 59); // sasaran < 60 bulan
                $bLahir = 2.8;
                $tLahir = 45.0; // Sangat pendek dari lahir (bayi kecil)
                $this->createBalitaAndVisits($faker, $posyandu, $jadwalLamaList, $jadwalHariIni, $kaderList, 
                    'Stunting', $umurSekarang, $bLahir, $tLahir, 0.2, 0.4, true); 
            }

            // 3. Weight Faltering (3 Anak)
            for ($i = 0; $i < 3; $i++) {
                $umurSekarang = mt_rand(12, 36);
                $bLahir = 3.0; 
                $tLahir = 48.0;
                $this->createBalitaAndVisits($faker, $posyandu, $jadwalLamaList, $jadwalHariIni, $kaderList, 
                    'Faltering', $umurSekarang, $bLahir, $tLahir, 0.1, 0.7, false); 
            }

            // 4. Wasting / Gizi Buruk (2 Anak)
            for ($i = 0; $i < 2; $i++) {
                $umurSekarang = mt_rand(18, 48);
                $bLahir = 2.5; 
                $tLahir = 46.0;
                $this->createBalitaAndVisits($faker, $posyandu, $jadwalLamaList, $jadwalHariIni, $kaderList, 
                    'Wasting', $umurSekarang, $bLahir, $tLahir, 0.08, 0.6, true);
            }
        }
    }

    private function createBalitaAndVisits($faker, $posyandu, $jadwals, $jadwalLive, $kaderList, $tipe, $umurSekarang, $bLahir, $tLahir, $bInc, $tInc, $kiaKecil)
    {
        $now = Carbon::now();
        $jk = $faker->randomElement(['L', 'P']);
        $tglLahir = $now->copy()->subMonthsNoOverflow($umurSekarang)->format('Y-m-d');

        // created_at = tanggal lahir: riwayat keanggotaan posyandu (dan S dasbor) dimulai sejak
        // pendaftaran, jadi data demo harus terdaftar sebelum kunjungan historisnya.
        $balita = new Balita([
            'nik' => $faker->numerify('1371############'), 'nomor_kk' => $faker->numerify('1371############'), 
            'nama_anak' => 'Anak ' . $tipe . ' ' . $faker->firstName(),
            'jenis_kelamin' => $jk, 'tgl_lahir' => $tglLahir,
            'anak_ke' => mt_rand(1, 4), 'usia_hamil' => $kiaKecil ? mt_rand(34, 36) : mt_rand(38, 40), 
            'berat_lahir' => $kiaKecil ? 2.3 : 3.1, 'panjang_lahir' => $kiaKecil ? 45 : 49, 'lingkar_kepala_lahir' => 34,
            'punya_buku_kia' => true, 'kia_bayi_kecil' => $kiaKecil, 'imd' => !$kiaKecil,
            'nik_ortu' => $faker->numerify('1371############'), 'nama_ortu' => $faker->name(), 'hp_ortu' => $faker->phoneNumber(), 
            'alamat_lengkap' => $faker->address(),
            'nagari_id' => $posyandu->nagari_id, 'posyandu_id' => $posyandu->id,
        ]);
        $balita->created_at = Carbon::parse($tglLahir)->setTime(9, 0);
        $balita->save();

        // HISTORI 12 BULAN
        foreach ($jadwals as $index => $jadwalHistori) {
            
            // Probabilitas Mangkir 15%
            $isMangkir = (mt_rand(1, 100) <= 15);
            $isSweeping = false;
            
            if ($isMangkir) {
                // Dari yang mangkir, 50% di-sweeping, 50% benar-benar kosong riwayatnya
                if (mt_rand(1, 100) <= 50) {
                    $isSweeping = true;
                } else {
                    continue; // Skip bulan ini (tidak ada riwayat sama sekali)
                }
            }

            $umurBulanSaatIni = (int) Carbon::parse($balita->tgl_lahir)->diffInMonths(Carbon::parse($jadwalHistori->tanggal_sesi), false); // bulan penuh

            // Jika belum lahir pada tanggal sesi jadwal ini, atau sudah lebih dari 60 bulan (lulus balita), skip kunjungan
            if ($umurBulanSaatIni < 0 || $umurBulanSaatIni > 60) continue;

            $beratSaatIni = $bLahir + ($umurBulanSaatIni * $bInc) + (mt_rand(-2, 2)/10);
            $tinggiSaatIni = $tLahir + ($umurBulanSaatIni * $tInc) + (mt_rand(-2, 2)/10);

            $bulanSesi = (int) Carbon::parse($jadwalHistori->tanggal_sesi)->format('n');

            // Logika Klinis Ekstra
            $isBulanVitA = in_array($bulanSesi, [2, 8]); // Februari dan Agustus
            $dapatVitA = $isBulanVitA && $umurBulanSaatIni >= 6;
            $dapatAsiEksklusif = $umurBulanSaatIni < 6 ? true : null;
            $isImunisasi = in_array($umurBulanSaatIni, [1, 2, 3, 4, 9, 18]);
            $isRujuk = mt_rand(1, 100) > 95; // 5% chance rujuk karena gizi buruk (dummy)

            $nakesTindakanId = $jadwalHistori->petugas->first()->id ?? null;

            $kunjunganHistori = KunjunganBalita::create([
                'balita_id' => $balita->id, 
                'jadwal_posyandu_id' => $jadwalHistori->id,
                'tgl_kunjungan' => $isSweeping ? Carbon::parse($jadwalHistori->tanggal_sesi)->addDays(1)->format('Y-m-d') : $jadwalHistori->tanggal_sesi, 
                'jenis_kunjungan' => $isSweeping ? 'kunjungan_rumah' : 'posyandu',
                'status_pelayanan' => 'selesai',
                'berat' => $beratSaatIni, 'tinggi' => $tinggiSaatIni, 'lila' => 13.0 + ($index * 0.1), 'lingkar_kepala' => 42.0 + ($index * 0.5), 
                'cara_ukur' => $umurBulanSaatIni < 24 ? 'terlentang' : 'berdiri',
                
                // Flag Medis Spesifik (ILP)
                'vit_a' => $dapatVitA, 'obat_cacing' => ($isBulanVitA && $umurBulanSaatIni >= 13), // kartu bantu: 0-12 bulan kosong
                'imunisasi' => $isImunisasi, 'detail_imunisasi' => $isImunisasi ? 'Imunisasi Dasar/Lanjutan' : null,
                'asi_eksklusif' => $dapatAsiEksklusif, 'mbg' => true,
                'edukasi' => true, 'rujuk' => $isRujuk,
                
                // Rotasi acak kader per kunjungan
                'kader_pendaftaran_id' => $kaderList->random()->id,
                'kader_pengukur_id' => $kaderList->random()->id,
                'kader_pencatat_id' => $kaderList->random()->id,
                'kader_penyuluh_id' => $kaderList->random()->id,
                
                // Medis (Langkah 4) dikunci ke Nakes dari jadwal (Jika sweeping bisa tetap kader, tapi kita samakan nakes jika ada)
                'nakes_tindakan_id' => $isSweeping ? $kaderList->random()->id : $nakesTindakanId,
                'catatan_kesehatan' => $isSweeping ? 'Sweeping kunjungan rumah.' : 'Pemeriksaan rutin.',
            ]);

            // MPASI Evaluasi
            // Evaluasi hanya di sesi yang punya jadwal MPASI (sekali per triwulan).
            if ($umurBulanSaatIni >= 6 && $umurBulanSaatIni <= 23) {
                // Ambil jadwal MPASI yang terkait dengan jadwal_posyandu_id ini
                $jadwalMpasi = \App\Models\JadwalMonitoringMpasi::with('petugas')->where('jadwal_posyandu_id', $jadwalHistori->id)->first();
                if ($jadwalMpasi) {
                    EvaluasiMpasiBalita::create([
                        'balita_id' => $balita->id,
                        'jadwal_mpasi_id' => $jadwalMpasi->id,
                        'created_by' => $jadwalMpasi->petugas->first()->id ?? $kaderList->random()->id,
                        // Sama dengan tanggal kunjungan (sweeping: H+1), seperti yang dikirim FE.
                        'tanggal_monitoring' => $kunjunganHistori->tgl_kunjungan,
                        'asi' => true, 'mpasi_sereal' => true, 'mpasi_kacang' => false,
                        'mpasi_susu' => true, 'mpasi_daging_unggas' => true, 'mpasi_telur' => true,
                        'mpasi_buah_sayur_vita' => true, 'mpasi_buah_sayur_lain' => true,
                        'dapat_intervensi' => false,
                    ]);
                }
            }
        }

        // SIMULASI JADWAL LIVE HARI INI (Jika Ada)
        if ($jadwalLive) {
            $randStatus = mt_rand(1, 100);
            $statusLive = 'selesai';
            
            if ($randStatus <= 20) $statusLive = 'antri_meja_2';
            elseif ($randStatus <= 40) $statusLive = 'antri_meja_3';
            elseif ($randStatus <= 60) $statusLive = 'antri_meja_4';
            elseif ($randStatus <= 80) $statusLive = 'antri_meja_5';
            
            $umurBulanLive = (int) Carbon::parse($balita->tgl_lahir)->diffInMonths(Carbon::parse($jadwalLive->tanggal_sesi), false);
            if ($umurBulanLive >= 0 && $umurBulanLive < 60) {
                $kunjunganLive = KunjunganBalita::create([
                    'balita_id' => $balita->id,
                    'jadwal_posyandu_id' => $jadwalLive->id,
                    'tgl_kunjungan' => $jadwalLive->tanggal_sesi,
                    'jenis_kunjungan' => 'posyandu',
                    'status_pelayanan' => $statusLive,
                    'kader_pendaftaran_id' => $kaderList->random()->id,
                ]);

                // Isi data parsial jika sudah melewati meja tertentu
                if (in_array($statusLive, ['antri_meja_3', 'antri_meja_4', 'antri_meja_5', 'selesai'])) {
                    $beratSaatIni = $bLahir + ($umurBulanLive * $bInc);
                    $tinggiSaatIni = $tLahir + ($umurBulanLive * $tInc);
                    
                    $kunjunganLive->update([
                        'berat' => $beratSaatIni, 'tinggi' => $tinggiSaatIni,
                        'cara_ukur' => $umurBulanLive < 24 ? 'terlentang' : 'berdiri',
                        'kader_pengukur_id' => $kaderList->random()->id,
                    ]);
                }
                
                if (in_array($statusLive, ['antri_meja_4', 'antri_meja_5', 'selesai'])) {
                    $kunjunganLive->update(['kader_pencatat_id' => $kaderList->random()->id]);
                }

                if (in_array($statusLive, ['antri_meja_5', 'selesai'])) {
                    $kunjunganLive->update(['nakes_tindakan_id' => $jadwalLive->petugas->first()->id ?? null]);
                }

                if ($statusLive === 'selesai') {
                    $kunjunganLive->update(['kader_penyuluh_id' => $kaderList->random()->id]);
                }
            }
        }
    }
}
