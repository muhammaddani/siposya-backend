<?php

namespace App\Console\Commands;

use App\Models\Balita;
use App\Models\EvaluasiMpasiBalita;
use App\Models\IbuHamil;
use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\Kehamilan;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\EvaluasiMpasiBalitaService;
use App\Services\JadwalPosyanduService;
use App\Services\KunjunganBalitaService;
use App\Services\KunjunganBumilService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Prasyarat User Acceptance Testing (UAT) pada data dummy seeder. Hanya untuk lingkungan non-produksi.
 *
 * Tahap 1 (pagi hari UAT, sesudah `migrate:fresh --seed`): memilih satu posyandu, menggeser sesi
 * bulan ini ke hari ini (terjadwal + disetujui) beserta jadwal MPASI dan petugasnya, memilih data
 * acuan untuk setiap test case, lalu menulis lembar data uji. Pilihan disimpan agar tahap 2 memakai
 * data yang sama.
 *
 * Tahap 2 (`--antrean`, sesudah sesi dibuka): mengisi antrean contoh lewat service aplikasi (aturan
 * bisnis sama dengan UI) agar responden bidan, nakes, dan petugas gizi bisa diuji tanpa menunggu
 * responden kader pada hari yang sama.
 */
class UatSiapkan extends Command
{
    protected $signature = 'uat:siapkan
        {--posyandu= : ID posyandu yang dipakai (default: dipilih otomatis)}
        {--antrean : Tahap 2: isi antrean contoh pada sesi hari ini yang sudah dibuka}
        {--buka-sesi : Bersama --antrean: buka sesi hari ini atas nama bidan bila belum dibuka}
        {--ganti-sandi : Ganti kata sandi SEMUA akun (diminta tersembunyi), karena BE terbuka lewat ngrok}
        {--url-fe=https://siposia-silk.vercel.app : Alamat FE yang dibuka responden}
        {--keluaran= : Path file lembar data uji (default storage/app/uat/data-uji-<tanggal>.md)}
        {--json : Cetak hasil sebagai JSON (untuk skrip gladi)}';

    protected $description = 'Siapkan data dan sesi hari ini untuk UAT (hanya lingkungan non-produksi)';

    private Carbon $hariIni;

    public function handle(): int
    {
        if (app()->isProduction()) {
            $this->error('Perintah ini mengubah data dan hanya boleh dijalankan di lingkungan lokal/e2e, bukan produksi.');

            return self::FAILURE;
        }
        $this->hariIni = Carbon::today();

        if ($this->option('ganti-sandi') && ! $this->gantiSandi()) {
            return self::FAILURE;
        }

        try {
            $hasil = $this->option('antrean') ? $this->tahapAntrean() : $this->tahapSiapkan();
        } catch (\RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        if ($this->option('json')) {
            $this->line('JSON:'.json_encode($hasil, JSON_UNESCAPED_UNICODE));
        }

        return self::SUCCESS;
    }

    // ------------------------------------------------------------------ tahap 1

    private function tahapSiapkan(): array
    {
        [$posyandu, $sesi, $pilihan] = $this->pilihPosyandu();

        $kepala = User::where('role', 'kepala_puskesmas')->orderBy('id')->firstOrFail();
        $koordGizi = User::where('role', 'koordinator_gizi')->orderBy('id')->firstOrFail();
        $koordImun = User::where('role', 'koordinator_imunisasi')->orderBy('id')->firstOrFail();

        DB::transaction(function () use ($posyandu, $sesi, $kepala, $koordGizi, $koordImun, &$pilihan) {
            // Sesi hari ini: belum dibuka, sudah disetujui. Sesi yang hari ini sudah dibuka/ditutup dibiarkan.
            if (! $sesi) {
                $sesi = JadwalPosyandu::create([
                    'posyandu_id' => $posyandu->id, 'tanggal_sesi' => $this->hariIni->toDateString(),
                    'status' => 'terjadwal', 'status_acc' => 'disetujui',
                    'dijadwalkan_oleh' => $koordImun->id, 'acc_oleh' => $kepala->id,
                ]);
                $pilihan['catatan'][] = 'Posyandu ini tidak punya sesi bulan ini yang belum berjalan; dibuat sesi tambahan hari ini khusus UAT.';
            } elseif ($sesi->status === 'terjadwal') {
                $sesi->forceFill([
                    'tanggal_sesi' => $this->hariIni->toDateString(), 'status_acc' => 'disetujui', 'acc_oleh' => $kepala->id,
                    'waktu_buka' => null, 'waktu_tutup' => null, 'dibuka_oleh' => null, 'ditutup_oleh' => null,
                ])->save();
            }

            $nakes = $this->petugasBebas('nakes', $sesi, fn ($q) => $q->whereIn('id', DB::table('jadwal_posyandu_petugas')
                ->join('jadwal_posyandus', 'jadwal_posyandus.id', '=', 'jadwal_posyandu_petugas.jadwal_posyandu_id')
                ->whereDate('jadwal_posyandus.tanggal_sesi', $this->hariIni)->where('jadwal_posyandus.id', '!=', $sesi->id)
                ->select('user_id')));
            $sesi->petugas()->sync([$nakes->id]);

            $mpasi = $sesi->jadwalMonitoringMpasi()->first();
            if (! $mpasi) {
                $mpasi = JadwalMonitoringMpasi::create([
                    'jadwal_posyandu_id' => $sesi->id, 'status_acc' => 'disetujui',
                    'dijadwalkan_oleh' => $koordGizi->id, 'acc_oleh' => $kepala->id,
                ]);
            } elseif ($mpasi->status_acc !== 'disetujui') {
                $mpasi->forceFill(['status_acc' => 'disetujui', 'acc_oleh' => $kepala->id])->save();
            }
            $gizi = $this->petugasBebas('petugas_gizi', $sesi, fn ($q) => $q->whereIn('id', DB::table('jadwal_mpasi_petugas')
                ->join('jadwal_monitoring_mpasis as jm', 'jm.id', '=', 'jadwal_mpasi_petugas.jadwal_mpasi_id')
                ->join('jadwal_posyandus as jp', 'jp.id', '=', 'jm.jadwal_posyandu_id')
                ->whereDate('jp.tanggal_sesi', $this->hariIni)->where('jm.id', '!=', $mpasi->id)
                ->select('user_id')));
            $mpasi->petugas()->sync([$gizi->id]);

            $pilihan['sesi_id'] = $sesi->id;
            $pilihan['sesi_status'] = $sesi->status;
            $pilihan['akun']['nakes'] = $nakes->username;
            $pilihan['akun']['petugas_gizi'] = $gizi->username;
            $pilihan['akun']['kepala_puskesmas'] = $kepala->username;
            $pilihan['akun']['koordinator_gizi'] = $koordGizi->username;
            $pilihan['akun']['koordinator_imunisasi'] = $koordImun->username;
            $pilihan['akun']['admin'] = User::where('role', 'admin')->orderBy('id')->value('username');

            if (! isset($pilihan['jadwal'])) {
                $this->siapkanJadwalLain($posyandu, $pilihan, $koordGizi);
            }
        });

        if ($pilihan['sesi_status'] !== 'terjadwal') {
            $pilihan['catatan'][] = "Sesi hari ini sudah berstatus {$pilihan['sesi_status']}. Untuk mengulang dari awal jalankan migrate:fresh --seed lalu perintah ini.";
        }

        $this->simpanPilihan($pilihan);
        $berkas = $this->tulisLembar($pilihan);
        if (! $this->option('json')) {
            $this->info("Siap: {$pilihan['posyandu']} (sesi #{$pilihan['sesi_id']}, {$this->hariIni->format('d-m-Y')}).");
            $this->line("Lembar data uji: {$berkas}");
            foreach ($pilihan['catatan'] ?? [] as $c) {
                $this->warn($c);
            }
        }

        return $pilihan;
    }

    /** @return array{0: Posyandu, 1: ?JadwalPosyandu, 2: array} */
    private function pilihPosyandu(): array
    {
        // Perintah diulang di hari yang sama: tetap di posyandu yang sudah dipilih.
        $pilihanLama = is_file($this->pathPilihan()) ? json_decode(file_get_contents($this->pathPilihan()), true) : null;
        if ($pilihanLama && ! $this->pilihanMasihCocok($pilihanLama)) {
            // Mis. DB di-seed ulang di hari yang sama: ID lama kini milik sasaran lain.
            $this->warn('Pilihan UAT tersimpan hari ini tidak cocok dengan isi DB (DB di-seed ulang?); data acuan dipilih ulang.');
            $pilihanLama = null;
        }
        $kandidat = Posyandu::query()->orderBy('id')
            ->when($this->option('posyandu') ?: ($pilihanLama['posyandu_id'] ?? null), fn ($q, $id) => $q->whereKey($id))->get();

        // Utamakan posyandu yang masih punya sesi bulan ini yang belum berjalan; sesi tambahan hanya
        // bila tidak ada. Sesi hari ini yang sudah dibuka (mis. dari seeder) dilewati, karena
        // UAT-BDN-01 menguji pembukaan sesi.
        $sesiTersisa = fn (Posyandu $p) => JadwalPosyandu::withoutGlobalScopes()->where('posyandu_id', $p->id)
            ->whereYear('tanggal_sesi', $this->hariIni->year)->whereMonth('tanggal_sesi', $this->hariIni->month)
            ->where('status', 'terjadwal')->where('status_acc', '!=', 'ditolak')->exists();
        $sudahDibukaHariIni = fn (Posyandu $p) => JadwalPosyandu::withoutGlobalScopes()->where('posyandu_id', $p->id)
            ->whereDate('tanggal_sesi', $this->hariIni)->where('status', '!=', 'terjadwal')->exists();
        if (! $pilihanLama) {
            $kandidat = $kandidat->reject($sudahDibukaHariIni)->sortBy(fn ($p) => [$sesiTersisa($p) ? 0 : 1, $p->id])->values();
        }

        $alasan = [];
        foreach ($kandidat as $posyandu) {
            // Petugas yang juga punya sesi hari ini di posyandu lain dilewati: widget sesi memilih otomatis
            // posyandu bersesi hari ini, sehingga responden bisa melihat posyandu yang salah.
            $sesiLainHariIni = fn (User $u) => JadwalPosyandu::withoutGlobalScopes()
                ->whereIn('posyandu_id', $u->posyandus()->where('posyandus.id', '!=', $posyandu->id)->pluck('posyandus.id'))
                ->whereDate('tanggal_sesi', $this->hariIni)->exists();
            $bidan = $posyandu->users()->where('role', 'bidan')->orderBy('users.id')->get()->first(fn ($u) => ! $sesiLainHariIni($u));
            $kader = $posyandu->users()->where('role', 'kader')->orderBy('users.id')->get()->first(fn ($u) => ! $sesiLainHariIni($u));
            if (! $bidan || ! $kader) {
                $alasan[] = "{$posyandu->nama_posyandu}: tidak ada bidan/kader yang bebas dari sesi hari ini di posyandu lain";

                continue;
            }

            // Sesi bulan ini yang belum berjalan, atau sesi yang sudah bertanggal hari ini (perintah diulang).
            $sesi = JadwalPosyandu::withoutGlobalScopes()->where('posyandu_id', $posyandu->id)
                ->whereDate('tanggal_sesi', $this->hariIni)->first()
                ?? JadwalPosyandu::withoutGlobalScopes()->where('posyandu_id', $posyandu->id)
                    ->whereYear('tanggal_sesi', $this->hariIni->year)->whereMonth('tanggal_sesi', $this->hariIni->month)
                    ->where('status', 'terjadwal')->where('status_acc', '!=', 'ditolak')->orderBy('tanggal_sesi')->first();

            // MPASI hanya boleh satu per triwulan: sesi hari ini harus memegang jadwal MPASI triwulan ini.
            $mpasiLain = JadwalMonitoringMpasi::diTriwulanYangSama($posyandu->id, $this->hariIni, $sesi?->id)->exists();
            if ($mpasiLain && ! $sesi?->jadwalMonitoringMpasi()->exists()) {
                $alasan[] = "{$posyandu->nama_posyandu}: jadwal MPASI triwulan ini ada di sesi lain";

                continue;
            }

            // Pengulangan di hari yang sama memakai data acuan yang sama (sasaran bisa sudah dihapus/diubah UAT).
            $data = $pilihanLama
                ? array_intersect_key($pilihanLama, array_flip(['balita_mpasi', 'balita_langkah4', 'balita_mangkir', 'balita_hapus',
                    'bumil_persalinan', 'bumil_langkah4', 'bumil_mangkir', 'acuan_ibu_dobel', 'balita_baru', 'bumil_baru', 'jadwal']))
                : $this->pilihDataSasaran($posyandu);
            if (isset($data['balita_baru'])) {
                $data['balita_baru'] += ['berat_lahir' => 3.1]; // pilihan tersimpan sebelum berat lahir wajib
            }
            if ($data === null) {
                $alasan[] = "{$posyandu->nama_posyandu}: data sasaran kurang";

                continue;
            }

            return [$posyandu, $sesi, $data + [
                'tanggal' => $this->hariIni->toDateString(),
                'posyandu_id' => $posyandu->id,
                'posyandu' => $posyandu->nama_posyandu,
                'nagari' => $posyandu->nagari?->nama_nagari,
                'akun' => ['bidan' => $bidan->username, 'kader' => $kader->username],
                'catatan' => [],
            ]];
        }

        throw new \RuntimeException("Tidak ada posyandu yang memenuhi syarat UAT hari ini. Jalankan migrate:fresh --seed lalu ulangi.\n- ".implode("\n- ", array_slice($alasan, 0, 8)));
    }

    /** Data acuan per test case dari sasaran posyandu ini; null bila tidak cukup. */
    private function pilihDataSasaran(Posyandu $posyandu): ?array
    {
        $umur = fn ($b) => (int) Carbon::parse($b->tgl_lahir)->diffInMonths($this->hariIni);
        $awalTw = $this->hariIni->copy()->startOfQuarter();

        $balita = Balita::withoutGlobalScopes()->where('posyandu_id', $posyandu->id)->sasaranPadaTanggal($this->hariIni)
            ->orderBy('id')->get();
        $sudahMpasi = EvaluasiMpasiBalita::whereIn('balita_id', $balita->pluck('id'))
            ->whereDate('tanggal_monitoring', '>=', $awalTw)->pluck('balita_id')->all();

        $ambil = function ($koleksi, callable $syarat, array &$terpakai) {
            $x = $koleksi->first(fn ($i) => ! in_array($i->id, $terpakai, true) && $syarat($i));
            if ($x) {
                $terpakai[] = $x->id;
            }

            return $x;
        };
        $pakaiB = [];
        $mpasi = $ambil($balita, fn ($b) => $umur($b) >= 7 && $umur($b) <= 20 && ! in_array($b->id, $sudahMpasi, true), $pakaiB);
        $langkah4 = $ambil($balita, fn ($b) => $umur($b) >= 12 && $umur($b) <= 48, $pakaiB);
        $mangkir = $ambil($balita, fn ($b) => $umur($b) >= 12 && $umur($b) <= 48, $pakaiB);
        $hapus = $ambil($balita, fn ($b) => $umur($b) >= 12 && $umur($b) <= 56, $pakaiB);

        $hamil = Kehamilan::query()->where('status', 'aktif')->whereNull('deleted_at')
            ->whereHas('ibu', fn ($q) => $q->withoutGlobalScopes()->where('posyandu_id', $posyandu->id))
            ->berlangsungPada($this->hariIni)->with(['ibu' => fn ($q) => $q->withoutGlobalScopes()])->orderBy('hpht')->get();
        $pakaiK = [];
        $persalinan = $ambil($hamil, fn ($k) => Carbon::parse($k->hpht)->diffInDays($this->hariIni) >= 196, $pakaiK);
        $bumilL4 = $ambil($hamil->reverse()->values(), fn ($k) => true, $pakaiK);
        $bumilMangkir = $ambil($hamil->reverse()->values(), fn ($k) => true, $pakaiK);

        $acuanIbu = IbuHamil::withoutGlobalScopes()->where('posyandu_id', $posyandu->id)
            ->whereNotIn('id', collect([$persalinan, $bumilL4, $bumilMangkir])->filter()->map->ibu_hamil_id)
            ->orderByDesc('id')->first();

        if (! $mpasi || ! $langkah4 || ! $mangkir || ! $hapus || ! $persalinan || ! $bumilL4 || ! $bumilMangkir || ! $acuanIbu) {
            return null;
        }

        $b = fn (Balita $x) => ['id' => $x->id, 'nama' => $x->nama_anak, 'nik' => $x->nik, 'umur_bulan' => $umur($x)];
        $k = fn (Kehamilan $x) => ['id' => $x->ibu_hamil_id, 'kehamilan_id' => $x->id, 'nama' => $x->ibu->nama_ibu, 'nik' => $x->ibu->nik,
            'usia_kehamilan_minggu' => intdiv(Carbon::parse($x->hpht)->diffInDays($this->hariIni), 7)];

        return [
            'balita_mpasi' => $b($mpasi),          // tahap 2: dievaluasi MPASI hari ini (PGZ-02)
            'balita_langkah4' => $b($langkah4),    // tahap 2: menunggu Langkah 4 (BDN-04)
            'balita_mangkir' => $b($mangkir),      // tidak dilayani; kunjungan rumah sesudah sesi ditutup (KDR-06)
            'balita_hapus' => $b($hapus),          // BDN-06
            'bumil_persalinan' => $k($persalinan), // BDN-05
            'bumil_langkah4' => $k($bumilL4),      // tahap 2: menunggu Langkah 4 (NKS-01/02)
            'bumil_mangkir' => $k($bumilMangkir),  // NKS-03
            'acuan_ibu_dobel' => ['nama' => $acuanIbu->nama_ibu, 'tanggal_lahir' => Carbon::parse($acuanIbu->tanggal_lahir)->toDateString()],
            'balita_baru' => [
                'nik' => $this->nikBaru(), 'nama' => 'Balita Uji UAT', 'jenis_kelamin' => 'P',
                'tgl_lahir' => $this->hariIni->copy()->subMonthsNoOverflow(9)->toDateString(), 'anak_ke' => 1, 'usia_hamil' => 39, 'berat_lahir' => 3.1,
                'nama_ortu' => 'Ibu Uji UAT', 'nik_ortu' => $this->nikBaru(), 'alamat' => 'Jl. Uji UAT No. 1',
            ],
            'bumil_baru' => [
                'nik' => $this->nikBaru(), 'nama' => 'Ibu Hamil Uji UAT', 'tanggal_lahir' => $this->hariIni->copy()->subYears(26)->toDateString(),
                'hpht' => $this->hariIni->copy()->subWeeks(12)->toDateString(), 'kehamilan_ke' => 1, 'alamat' => 'Jl. Uji UAT No. 2',
            ],
        ];
    }

    /** Jadwal untuk test case koordinator dan kepala puskesmas (posyandu lain, bulan +1 dan +2). */
    private function siapkanJadwalLain(Posyandu $utama, array &$pilihan, User $koordGizi): void
    {
        $lain = Posyandu::query()->whereKeyNot($utama->id)->orderBy('id')->get()
            ->filter(fn ($p) => $p->users()->where('role', 'bidan')->exists())->values();
        if ($lain->count() < 5) {
            throw new \RuntimeException('Butuh minimal 6 posyandu ber-bidan untuk data jadwal UAT.');
        }
        $bulanDepan = $this->hariIni->copy()->startOfMonth()->addMonthNoOverflow();
        $bulanPlus2 = $this->hariIni->copy()->startOfMonth()->addMonthsNoOverflow(2);
        $hariKerja = function (Carbon $awal, int $tgl) {
            $d = $awal->copy()->day($tgl);
            while ($d->isWeekend()) {
                $d->addDay();
            }

            return $d;
        };
        $sesiBulan = fn (Posyandu $p, Carbon $bulan) => JadwalPosyandu::withoutGlobalScopes()->where('posyandu_id', $p->id)
            ->whereYear('tanggal_sesi', $bulan->year)->whereMonth('tanggal_sesi', $bulan->month)->first();

        // KIM-01/04 dan KIM-03 butuh posyandu tanpa jadwal di bulan +2; KIM-02 posyandu lain.
        $tanpaPlus2 = $lain->filter(fn ($p) => ! $sesiBulan($p, $bulanPlus2))->values();
        [$p2, $p3, $p4] = [$tanpaPlus2[0], $tanpaPlus2[1], $tanpaPlus2[2]];
        $tglKim = $hariKerja($bulanPlus2, 10);
        $petugasKim = User::where('role', 'nakes')->orderBy('id')->first();

        // KPS-01/02: jadwal bulan depan berstatus menunggu dari seeder.
        $menunggu = fn (Posyandu $p) => JadwalPosyandu::withoutGlobalScopes()->where('posyandu_id', $p->id)
            ->where('status_acc', 'menunggu')->whereDate('tanggal_sesi', '>=', $this->hariIni)->orderBy('tanggal_sesi')->first();

        // KGZ-01: sesi mendatang (menunggu/disetujui) yang triwulannya belum punya MPASI di posyandunya.
        // KPS-03: cadangan jadwal MPASI menunggu (bila KGZ-01 belum dijalankan) di posyandu lain.
        // Setiap test case jadwal memakai posyandu berbeda agar tidak saling mengganggu (mis. KPS-02 menolak
        // jadwal yang dibutuhkan KGZ-01).
        $terpakai = [$p2->id, $p3->id, $p4->id];
        $bebasMpasi = $lain->reject(fn ($p) => in_array($p->id, $terpakai, true))->map(function ($p) use ($sesiBulan, $bulanDepan) {
            $s = $sesiBulan($p, $bulanDepan);

            return $s && $s->status === 'terjadwal' && ! JadwalMonitoringMpasi::diTriwulanYangSama($p->id, $s->tanggal_sesi)->exists()
                ? [$p, $s] : null;
        })->filter()->values();
        if ($bebasMpasi->count() < 2) {
            throw new \RuntimeException('Tidak ada cukup jadwal bulan depan tanpa MPASI untuk UAT-KGZ/KPS-03.');
        }
        [$pKgz, $sKgz] = $bebasMpasi[0];
        [$pKps3, $sKps3] = $bebasMpasi[1];
        if (! $sKps3->jadwalMonitoringMpasi()->exists()) {
            $cadangan = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $sKps3->id, 'status_acc' => 'menunggu', 'dijadwalkan_oleh' => $koordGizi->id]);
            $cadangan->petugas()->sync([User::where('role', 'petugas_gizi')->orderBy('id')->value('id')]);
        }

        $kps1 = $menunggu($p2);
        $kps2 = $menunggu($p3);
        $tgl = fn ($s) => Carbon::parse($s->tanggal_sesi)->toDateString();
        $pilihan['jadwal'] = [
            'kim01' => ['posyandu' => $p2->nama_posyandu, 'tanggal' => $tglKim->toDateString(), 'petugas' => $petugasKim?->nama_lengkap],
            'kim02' => ['posyandu' => $p3->nama_posyandu, 'tanggal' => $hariKerja($bulanPlus2, 13)->toDateString()],
            'kim03' => ['posyandu' => $p4->nama_posyandu, 'tanggal' => $tglKim->toDateString(), 'petugas' => $petugasKim?->nama_lengkap],
            'kim04' => ['tanggal_baru' => $hariKerja($bulanPlus2, 17)->toDateString()],
            'kgz01' => ['posyandu' => $pKgz->nama_posyandu, 'tanggal' => $tgl($sKgz)],
            'kgz02' => ['posyandu' => $utama->nama_posyandu, 'tanggal' => $this->hariIni->toDateString()],
            'kps01' => ['posyandu' => $p2->nama_posyandu, 'tanggal' => $kps1 ? $tgl($kps1) : null],
            'kps02' => ['posyandu' => $p3->nama_posyandu, 'tanggal' => $kps2 ? $tgl($kps2) : null],
            'kps03' => ['posyandu' => $pKps3->nama_posyandu, 'tanggal' => $tgl($sKps3)],
        ];
    }

    /** Petugas berperan $role yang belum bertugas di sesi lain hari ini (urutan id, deterministik). */
    private function petugasBebas(string $role, JadwalPosyandu $sesi, callable $sibuk): User
    {
        $u = User::where('role', $role)->whereNot(fn ($q) => $sibuk($q))->orderBy('id')->first();
        if (! $u) {
            throw new \RuntimeException("Tidak ada {$role} yang bebas hari ini.");
        }

        return $u;
    }

    private function nikBaru(): string
    {
        do {
            $nik = '1371'.str_pad((string) random_int(0, 999999999999), 12, '0', STR_PAD_LEFT);
        } while (Balita::withTrashed()->withoutGlobalScopes()->where('nik', $nik)->exists()
            || IbuHamil::withTrashed()->withoutGlobalScopes()->where('nik', $nik)->exists());

        return $nik;
    }

    // ------------------------------------------------------------------ tahap 2

    private function tahapAntrean(): array
    {
        $p = $this->bacaPilihan();
        $sesi = JadwalPosyandu::withoutGlobalScopes()->findOrFail($p['sesi_id']);
        $bidan = User::where('username', $p['akun']['bidan'])->firstOrFail();
        $kader = User::where('username', $p['akun']['kader'])->firstOrFail();

        if ($sesi->status === 'terjadwal' && $this->option('buka-sesi')) {
            app(JadwalPosyanduService::class)->startSesi($sesi->posyandu_id, $bidan);
            $sesi->refresh();
        }
        if ($sesi->status !== 'aktif') {
            throw new \RuntimeException("Sesi hari ini belum dibuka (status {$sesi->status}). Minta bidan membuka sesi (UAT-BDN-01), atau tambahkan --buka-sesi.");
        }

        $balitaSvc = app(KunjunganBalitaService::class);
        $bumilSvc = app(KunjunganBumilService::class);
        $ukurBalita = ['berat' => 9.4, 'tinggi' => 76.0, 'cara_ukur' => 'terlentang', 'lila' => 14.8, 'lingkar_kepala' => 45.5, 'pitting_edema' => 4];
        $tindakanBalita = ['vit_a' => false, 'imunisasi' => false, 'checklist_perkembangan_lengkap' => true, 'obat_cacing' => false, 'rujuk' => false];
        $hasil = [];

        // Balita menunggu Langkah 4 (UAT-BDN-04).
        $hasil['balita_langkah4'] = $this->siapkanKunjungan(KunjunganBalita::class, 'balita_id', $p['balita_langkah4']['id'], $sesi, function () use ($balitaSvc, $p, $kader, $ukurBalita) {
            $k = KunjunganBalita::findOrFail($balitaSvc->checkInBalita(Balita::withoutGlobalScopes()->findOrFail($p['balita_langkah4']['id']), $kader->id)['data']->id);
            $balitaSvc->ukurBalita($k, $ukurBalita, $kader);
            $balitaSvc->catatKia($k->refresh(), $kader);
        });

        // Ibu hamil menunggu Langkah 4 (UAT-NKS-01/02).
        $hasil['bumil_langkah4'] = $this->siapkanKunjungan(KunjunganBumil::class, 'ibu_hamil_id', $p['bumil_langkah4']['id'], $sesi, function () use ($bumilSvc, $p, $kader) {
            $k = KunjunganBumil::findOrFail($bumilSvc->checkInBumil(IbuHamil::withoutGlobalScopes()->findOrFail($p['bumil_langkah4']['id']), $kader->id)['data']->id);
            $bumilSvc->ukurBumil($k, ['berat' => 58.5, 'tinggi' => 155.0, 'lila' => 25.0], $kader);
            $bumilSvc->catatBukuKia($k->refresh(), $kader);
        });

        // Balita dengan evaluasi MPASI hari ini (UAT-PGZ-02), dilayani penuh sampai Langkah 5.
        $hasil['balita_mpasi'] = $this->siapkanKunjungan(KunjunganBalita::class, 'balita_id', $p['balita_mpasi']['id'], $sesi, function () use ($balitaSvc, $p, $kader, $bidan, $sesi, $ukurBalita, $tindakanBalita) {
            $k = KunjunganBalita::findOrFail($balitaSvc->checkInBalita(Balita::withoutGlobalScopes()->findOrFail($p['balita_mpasi']['id']), $kader->id)['data']->id);
            $balitaSvc->ukurBalita($k, $ukurBalita, $kader);
            $balitaSvc->catatKia($k->refresh(), $kader);
            $balitaSvc->tindakanMedis($k->refresh(), $tindakanBalita, $bidan);
            app(EvaluasiMpasiBalitaService::class)->storeEvaluasi([
                'balita_id' => $p['balita_mpasi']['id'], 'jadwal_mpasi_id' => $sesi->jadwalMonitoringMpasi()->value('id'),
                'tanggal_monitoring' => $this->hariIni->toDateString(), 'asi' => true, 'mpasi_sereal' => true, 'mpasi_kacang' => false,
                'mpasi_susu' => false, 'mpasi_daging_unggas' => true, 'mpasi_telur' => true, 'mpasi_buah_sayur_vita' => true,
                'mpasi_buah_sayur_lain' => false, 'dapat_intervensi' => false,
            ], $kader);
            $balitaSvc->edukasi($k->refresh(), ['edukasi' => true], $kader);
        });

        if (! $this->option('json')) {
            foreach ($hasil as $nama => $status) {
                $this->line("- {$nama}: {$status}");
            }
            $this->info('Antrean contoh siap.');
        }

        return $hasil;
    }

    private function siapkanKunjungan(string $model, string $kolom, int $id, JadwalPosyandu $sesi, callable $buat): string
    {
        $ada = $model::withoutGlobalScopes()->where($kolom, $id)->where('jadwal_posyandu_id', $sesi->id)->first();
        if ($ada) {
            return "sudah ada ({$ada->status_pelayanan})";
        }
        $buat();

        return 'dibuat ('.$model::withoutGlobalScopes()->where($kolom, $id)->where('jadwal_posyandu_id', $sesi->id)->value('status_pelayanan').')';
    }

    // ------------------------------------------------------------------ pendukung

    private function gantiSandi(): bool
    {
        $a = (string) $this->secret('Kata sandi baru untuk SEMUA akun (min. 10 karakter, tidak ditampilkan)');
        $b = (string) $this->secret('Ulangi kata sandi');
        if (strlen($a) < 10 || $a !== $b) {
            $this->error('Kata sandi tidak sama atau kurang dari 10 karakter. Tidak ada yang diubah.');

            return false;
        }
        $n = User::query()->update(['password' => Hash::make($a)]);
        DB::table('personal_access_tokens')->delete();
        $this->info("Kata sandi {$n} akun diganti; semua sesi login lama dicabut.");

        return true;
    }

    /** Sasaran acuan yang tersimpan masih ada dengan NIK yang sama (yang dihapus di UAT tetap dihitung). */
    private function pilihanMasihCocok(array $pilihan): bool
    {
        if (! Posyandu::whereKey($pilihan['posyandu_id'] ?? null)->exists()) {
            return false;
        }
        foreach (['balita_mpasi', 'balita_langkah4', 'balita_mangkir', 'balita_hapus'] as $kunci) {
            if (Balita::withoutGlobalScopes()->withTrashed()->whereKey($pilihan[$kunci]['id'] ?? null)->value('nik') !== ($pilihan[$kunci]['nik'] ?? null)) {
                return false;
            }
        }
        foreach (['bumil_persalinan', 'bumil_langkah4', 'bumil_mangkir'] as $kunci) {
            if (IbuHamil::withoutGlobalScopes()->withTrashed()->whereKey($pilihan[$kunci]['id'] ?? null)->value('nik') !== ($pilihan[$kunci]['nik'] ?? null)) {
                return false;
            }
        }

        return true;
    }

    /** Berkas UAT dipisah per database, agar gladi (DB e2e) tidak menimpa persiapan DB dev di hari yang sama. */
    private function folderUat(): string
    {
        $db = (string) config('database.connections.'.config('database.default').'.database');

        return storage_path('app/uat/'.(preg_replace('/[^A-Za-z0-9_-]+/', '_', pathinfo($db, PATHINFO_FILENAME)) ?: 'db'));
    }

    private function pathPilihan(): string
    {
        return $this->folderUat().'/pilihan-'.$this->hariIni->toDateString().'.json';
    }

    private function simpanPilihan(array $pilihan): void
    {
        @mkdir(dirname($this->pathPilihan()), 0775, true);
        file_put_contents($this->pathPilihan(), json_encode($pilihan, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    private function bacaPilihan(): array
    {
        if (! is_file($this->pathPilihan())) {
            throw new \RuntimeException('Belum ada persiapan UAT untuk hari ini. Jalankan uat:siapkan tanpa --antrean dulu.');
        }

        return json_decode(file_get_contents($this->pathPilihan()), true);
    }

    private function tulisLembar(array $p): string
    {
        $berkas = $this->option('keluaran') ?: $this->folderUat().'/data-uji-'.$this->hariIni->toDateString().'.md';
        @mkdir(dirname($berkas), 0775, true);
        $j = $p['jadwal'];
        $bb = $p['balita_baru'];
        $ib = $p['bumil_baru'];
        $tgl = fn ($d) => $d ? Carbon::parse($d)->format('d-m-Y') : '-';
        $sasaran = fn ($x) => "{$x['nama']} (NIK {$x['nik']})";

        $baris = [
            "# Lembar Data Uji UAT SIPOSYA, {$tgl($p['tanggal'])}",
            '',
            'Dibuat otomatis oleh `php artisan uat:siapkan`. Semua data adalah data dummy seeder, bukan data posyandu nyata.',
            'Kata sandi tidak dicantumkan di lembar ini; pendamping menyampaikannya langsung kepada responden.',
            '',
            "- **Alamat aplikasi (dibuka di HP responden):** {$this->option('url-fe')}",
            "- **Posyandu sesi hari ini:** {$p['posyandu']}".($p['nagari'] ? " (Nagari {$p['nagari']})" : '')." — sesi #{$p['sesi_id']}, status saat lembar dibuat: {$p['sesi_status']}",
            '- **Antrean contoh** untuk bidan, nakes, dan petugas gizi dibuat dengan `php artisan uat:siapkan --antrean` sesudah sesi dibuka.',
            '',
            '## Akun per peran',
            '',
            '| Kode | Peran | Username |',
            '|---|---|---|',
            "| R01 | Admin | `{$p['akun']['admin']}` |",
            "| R02 | Kepala Puskesmas | `{$p['akun']['kepala_puskesmas']}` |",
            "| R03 | Koordinator Imunisasi | `{$p['akun']['koordinator_imunisasi']}` |",
            "| R04 | Koordinator Gizi | `{$p['akun']['koordinator_gizi']}` |",
            "| R05 | Bidan | `{$p['akun']['bidan']}` |",
            "| R06 | Tenaga Kesehatan | `{$p['akun']['nakes']}` |",
            "| R07 | Kader | `{$p['akun']['kader']}` |",
            "| R08 | Petugas Gizi | `{$p['akun']['petugas_gizi']}` |",
            '',
            '## Data masukan per test case',
            '',
            '| Test case | Data yang dipakai |',
            '|---|---|',
            "| UAT-ADM-01 | Akun baru: username `kader_uat_{$this->hariIni->format('dm')}`, nama \"Kader Uji UAT\", peran Kader, posyandu {$p['posyandu']}; kata sandi bebas, dicatat pendamping |",
            "| UAT-ADM-02 | Posyandu baru \"Posyandu Uji UAT {$this->hariIni->format('dm')}\" di Nagari ".($p['nagari'] ?? '(nagari posyandu sesi)').' |',
            '| UAT-ADM-03 | Audit log, filter hari ini; cari perubahan dari ADM-01 dan ADM-02 |',
            "| UAT-KIM-01 | {$j['kim01']['posyandu']}, tanggal {$tgl($j['kim01']['tanggal'])}, petugas {$j['kim01']['petugas']} |",
            "| UAT-KIM-02 | {$j['kim02']['posyandu']}, tanggal {$tgl($j['kim02']['tanggal'])} |",
            "| UAT-KIM-03 | {$j['kim03']['posyandu']}, tanggal {$tgl($j['kim03']['tanggal'])} (sama dengan KIM-01): petugas {$j['kim03']['petugas']} tidak tersedia di pilihan |",
            "| UAT-KIM-04 | Ubah tanggal jadwal KIM-01 menjadi {$tgl($j['kim04']['tanggal_baru'])} |",
            "| UAT-KGZ-01 | Jadwal MPASI pada jadwal posyandu {$j['kgz01']['posyandu']} tanggal {$tgl($j['kgz01']['tanggal'])} |",
            "| UAT-KGZ-02 | Cari jadwal {$j['kgz02']['posyandu']} tanggal {$tgl($j['kgz02']['tanggal'])} di pilihan: tidak tersedia karena triwulan ini sudah punya jadwal MPASI |",
            '| UAT-KGZ-03 | Matriks MPASI '.$p['posyandu'].' |',
            "| UAT-KPS-01 | Setujui jadwal {$j['kps01']['posyandu']} tanggal {$tgl($j['kps01']['tanggal'])} (atau jadwal KIM-01 bila sudah dibuat) |",
            "| UAT-KPS-02 | Tolak jadwal {$j['kps02']['posyandu']} tanggal {$tgl($j['kps02']['tanggal'])} (atau jadwal KIM-02), alasan bebas |",
            "| UAT-KPS-03 | Setujui jadwal MPASI dari KGZ-01, atau cadangan: {$j['kps03']['posyandu']} tanggal {$tgl($j['kps03']['tanggal'])} |",
            "| UAT-BDN-02 / KDR-05 | Ibu baru: NIK {$ib['nik']}, nama \"{$ib['nama']}\", tgl lahir {$tgl($ib['tanggal_lahir'])}, HPHT {$tgl($ib['hpht'])}, kehamilan ke-{$ib['kehamilan_ke']}, buku KIA Ya, alamat \"{$ib['alamat']}\" |",
            "| UAT-BDN-03 | Nama \"{$p['acuan_ibu_dobel']['nama']}\", tgl lahir {$tgl($p['acuan_ibu_dobel']['tanggal_lahir'])}, NIK baru apa saja (16 digit) |",
            "| UAT-BDN-04 | Balita di antrean Langkah 4: hasil KDR-03, atau dari --antrean: {$sasaran($p['balita_langkah4'])} |",
            "| UAT-BDN-05 | {$sasaran($p['bumil_persalinan'])}, usia kehamilan {$p['bumil_persalinan']['usia_kehamilan_minggu']} minggu; tanggal persalinan hari ini, tempat Puskesmas |",
            "| UAT-BDN-06 | {$sasaran($p['balita_hapus'])}, alasan Pindah |",
            "| UAT-NKS-01 / 02 | Ibu di antrean Langkah 4: hasil KDR-05, atau dari --antrean: {$sasaran($p['bumil_langkah4'])}; TD 120/80 lalu uji \"120-80\" |",
            "| UAT-NKS-03 | Sesudah sesi ditutup: {$sasaran($p['bumil_mangkir'])} di daftar tidak hadir |",
            "| UAT-KDR-01..04 | Balita baru: NIK {$bb['nik']}, nama \"{$bb['nama']}\", perempuan, tgl lahir {$tgl($bb['tgl_lahir'])}, anak ke-{$bb['anak_ke']}, usia kandungan {$bb['usia_hamil']} minggu, berat lahir {$bb['berat_lahir']} kg, ortu \"{$bb['nama_ortu']}\" NIK {$bb['nik_ortu']}, alamat \"{$bb['alamat']}\" |",
            "| UAT-KDR-06 | Sesudah sesi ditutup: {$sasaran($p['balita_mangkir'])} di daftar tidak hadir |",
            "| UAT-PGZ-02 | Evaluasi MPASI hari ini: hasil KDR-04, atau dari --antrean: {$sasaran($p['balita_mpasi'])} |",
            '',
            'Jangan memakai sasaran di tabel ini untuk test case lain, supaya tidak saling mengganggu.',
        ];
        foreach ($p['catatan'] ?? [] as $c) {
            $baris[] = '';
            $baris[] = "> Catatan: {$c}";
        }
        file_put_contents($berkas, implode("\n", $baris)."\n");

        return $berkas;
    }
}
