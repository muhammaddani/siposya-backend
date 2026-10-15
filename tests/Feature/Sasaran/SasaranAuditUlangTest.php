<?php

namespace Tests\Feature\Sasaran;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\Kehamilan;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\RiwayatPosyanduSasaran;
use App\Models\User;
use App\Services\System\SasaranGraduationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Audit ulang 2026-10-15, kelompok 2: sasaran, riwayat, data dobel (S1, S3-S6, D1, D2). */
class SasaranAuditUlangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $nagari = Nagari::factory()->create();
        $this->posA = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->posB = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->bidanA = User::factory()->create(['role' => 'bidan']);
        $this->bidanA->posyandus()->attach($this->posA->id);
        $this->kaderB = User::factory()->create(['role' => 'kader']);
        $this->kaderB->posyandus()->attach($this->posB->id);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function riwayat($sasaran): array
    {
        return RiwayatPosyanduSasaran::where('sasaran_type', get_class($sasaran))->where('sasaran_id', $sasaran->id)
            ->orderBy('id')->get()
            ->map(fn ($r) => [$r->posyandu_id, Carbon::parse($r->mulai)->toDateString(), $r->selesai ? Carbon::parse($r->selesai)->toDateString() : null])
            ->all();
    }

    public function test_hapus_menyimpan_alasan_dan_pemulihan_menutup_riwayat_per_tanggal_hapus()
    {
        // S1: dulu baris A ditutup per tanggal pemulihan, sehingga S posyandu A untuk bulan-bulan
        // saat anak terhapus ikut menghitungnya (surut) setelah dipulihkan.
        Carbon::setTestNow('2026-01-10 09:00');
        $balita = Balita::factory()->create(['posyandu_id' => $this->posA->id, 'tgl_lahir' => '2025-06-01']);

        Carbon::setTestNow('2026-03-10 09:00');
        $this->actingAs($this->bidanA, 'sanctum')->deleteJson("/api/v1/sasaran/balita/{$balita->id}", ['alasan_hapus' => 'bukan_alasan'])
            ->assertStatus(422)->assertJsonValidationErrors(['alasan_hapus']);
        $this->actingAs($this->bidanA, 'sanctum')->deleteJson("/api/v1/sasaran/balita/{$balita->id}", ['alasan_hapus' => 'pindah'])->assertOk();
        $this->assertSame('pindah', Balita::withTrashed()->find($balita->id)->alasan_hapus);

        Carbon::setTestNow('2026-06-05 09:00');
        $this->actingAs($this->kaderB, 'sanctum')->postJson('/api/v1/sasaran/balita/restore-mutasi', [
            'nik' => $balita->nik, 'posyandu_id' => $this->posB->id, 'alamat_lengkap' => 'Alamat Baru', 'hp_ortu' => '081200001111',
        ])->assertOk();

        $pulih = Balita::find($balita->id);
        $this->assertNull($pulih->alasan_hapus);
        $this->assertSame('Alamat Baru', $pulih->alamat_lengkap);
        $this->assertSame('081200001111', $pulih->hp_ortu);
        // A ditutup per tanggal hapus; B dibuka hari pemulihan (satu baris, bukan dua).
        $this->assertSame([[$this->posA->id, '2026-01-10', '2026-03-10'], [$this->posB->id, '2026-06-05', null]], $this->riwayat($balita));
    }

    public function test_koreksi_posyandu_di_hari_yang_sama_tidak_meninggalkan_baris_nol_hari()
    {
        // D2: dulu A [hari ini, hari ini] lalu B -> ekspor identitas menganggap A posyandu pendaftaran.
        $bidanAB = User::factory()->create(['role' => 'bidan']);
        $bidanAB->posyandus()->attach([$this->posA->id, $this->posB->id]);
        $balita = Balita::factory()->create(['posyandu_id' => $this->posA->id]);

        $balita->update(['posyandu_id' => $this->posB->id]);

        $this->assertSame([[$this->posB->id, now()->toDateString(), null]], $this->riwayat($balita));
        $this->assertTrue(Balita::didaftarkanDiPosyandu($this->posB->id)->whereKey($balita->id)->exists());
        $this->assertFalse(Balita::didaftarkanDiPosyandu($this->posA->id)->whereKey($balita->id)->exists());

        // Pindah di hari lain tetap membuat baris baru.
        Carbon::setTestNow(now()->addDays(3));
        $balita->update(['posyandu_id' => $this->posA->id]);
        $this->assertCount(2, $this->riwayat($balita));
    }

    public function test_kelulusan_menyimpan_alasan_lulus()
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posA->id, 'tgl_lahir' => now()->subMonthsNoOverflow(61)->toDateString()]);

        app(SasaranGraduationService::class)->executeGraduation();

        $this->assertSame('lulus', Balita::withTrashed()->find($balita->id)->alasan_hapus);
    }

    public function test_hamil_baru_menolak_hpht_terlalu_lama_dan_sebelum_kehamilan_sebelumnya_berakhir()
    {
        // S3: dulu tanpa batas bawah -> kehamilan langsung ditutup sistem & ikut S bumil surut.
        $kaderA = User::factory()->create(['role' => 'kader']);
        $kaderA->posyandus()->attach($this->posA->id);
        $ibu = IbuHamil::factory()->create(['posyandu_id' => $this->posA->id]);
        Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => now()->subMonths(10)->toDateString(),
            'status' => 'selesai', 'tanggal_selesai' => now()->subMonth()->toDateString(), 'kepemilikan_buku_kia' => 1]);
        $data = ['kehamilan_ke' => 2, 'kepemilikan_buku_kia' => 1];

        $this->actingAs($kaderA, 'sanctum')->postJson("/api/v1/sasaran/bumil/{$ibu->id}/kehamilan", $data + ['hpht_pendaftaran' => now()->subYears(2)->toDateString()])
            ->assertStatus(422)->assertJsonPath('errors.hpht_pendaftaran.0', 'HPHT paling lama 11 bulan yang lalu.');
        $this->actingAs($kaderA, 'sanctum')->postJson("/api/v1/sasaran/bumil/{$ibu->id}/kehamilan", $data + ['hpht_pendaftaran' => now()->subMonths(2)->toDateString()])
            ->assertStatus(422)->assertJsonPath('errors.hpht_pendaftaran.0', 'HPHT harus sesudah tanggal berakhirnya kehamilan sebelumnya.');
        $this->actingAs($kaderA, 'sanctum')->postJson("/api/v1/sasaran/bumil/{$ibu->id}/kehamilan", $data + ['hpht_pendaftaran' => now()->subDays(10)->toDateString()])
            ->assertStatus(201);
    }

    public function test_pemulihan_ibu_hamil_menyimpan_kehamilan_baru_dari_form()
    {
        // S4: dulu HPHT, BB, LILA, buku KIA dari form dibuang; ibu dipulihkan tanpa kehamilan aktif.
        $ibu = IbuHamil::factory()->create(['posyandu_id' => $this->posA->id]);
        Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => now()->subMonths(14)->toDateString(),
            'status' => 'selesai', 'tanggal_selesai' => now()->subMonths(5)->toDateString(), 'kepemilikan_buku_kia' => 1]);
        $ibu->delete();

        $this->actingAs($this->kaderB, 'sanctum')->postJson('/api/v1/sasaran/bumil/restore-mutasi', [
            'nik' => $ibu->nik, 'posyandu_id' => $this->posB->id, 'no_telp' => '081377778888',
            'hpht_pendaftaran' => now()->subWeeks(8)->toDateString(), 'berat_badan_sebelum_hamil' => 52.5,
            'lila_baseline' => 24, 'kepemilikan_buku_kia' => 1,
        ])->assertOk();

        $ibu->refresh();
        $this->assertSame($this->posB->id, $ibu->posyandu_id);
        $this->assertSame('081377778888', $ibu->no_telp);
        $aktif = $ibu->kehamilans()->where('status', 'aktif')->first();
        $this->assertNotNull($aktif);
        $this->assertSame(2, (int) $aktif->kehamilan_ke);
        $this->assertSame(now()->subWeeks(8)->toDateString(), Carbon::parse($aktif->hpht)->toDateString());
    }

    public function test_filter_umur_tidak_meluber_di_akhir_bulan()
    {
        // S6: 31 Agustus - 6 bulan dulu = 3 Maret, sehingga anak 5 bulan masuk filter 6-23.
        Carbon::setTestNow('2026-08-31 10:00');
        $limaBulan = Balita::factory()->create(['posyandu_id' => $this->posA->id, 'tgl_lahir' => '2026-03-01']);
        $enamBulan = Balita::factory()->create(['posyandu_id' => $this->posA->id, 'tgl_lahir' => '2026-02-28']);

        $ids = collect($this->actingAs($this->bidanA, 'sanctum')->getJson('/api/v1/sasaran/balita?age_range=6-23')->assertOk()->json('data.data'))->pluck('id');
        $this->assertTrue($ids->contains($enamBulan->id));
        $this->assertFalse($ids->contains($limaBulan->id));
    }

    public function test_cek_data_dobel_menemukan_identitas_sama_dengan_nik_berbeda()
    {
        // Lapis a: anak yang dulu didaftarkan dengan NIK sementara dicari dari tanggal lahir + NIK ibu.
        $kaderA = User::factory()->create(['role' => 'kader']);
        $kaderA->posyandus()->attach($this->posA->id);
        $lama = Balita::factory()->create(['posyandu_id' => $this->posA->id, 'nama_anak' => 'Budi Santoso', 'tgl_lahir' => '2025-04-02', 'nik_ortu' => '1301024107950001']);

        $hasil = $this->actingAs($kaderA, 'sanctum')->getJson('/api/v1/sasaran/check-duplikat?tipe=balita&tgl_lahir=2025-04-02&nik_ortu=1301024107950001&nik=1301020204250009')
            ->assertOk()->json('data');
        $this->assertSame($lama->id, $hasil[0]['id']);
        $this->assertSame('Budi Santoso', $hasil[0]['nama']);

        // Posyandu lain: identitas disamarkan dan id tidak dikirim.
        $lain = $this->actingAs($this->kaderB, 'sanctum')->getJson('/api/v1/sasaran/check-duplikat?tipe=balita&tgl_lahir=2025-04-02&nik_ortu=1301024107950001')
            ->assertOk()->json('data.0');
        $this->assertNull($lain['id']);
        $this->assertSame('B*** S***', $lain['nama']);

        // NIK yang sama tidak dianggap dobel (ditangani cek NIK).
        $this->assertSame([], $this->actingAs($kaderA, 'sanctum')
            ->getJson("/api/v1/sasaran/check-duplikat?tipe=balita&tgl_lahir=2025-04-02&nik_ortu=1301024107950001&nik={$lama->nik}")->json('data'));

        // Ibu hamil: nama tanpa beda huruf besar/spasi + tanggal lahir.
        IbuHamil::factory()->create(['posyandu_id' => $this->posA->id, 'nama_ibu' => 'Siti Aminah', 'tanggal_lahir' => '1995-07-01']);
        $this->assertCount(1, $this->actingAs($kaderA, 'sanctum')
            ->getJson('/api/v1/sasaran/check-duplikat?tipe=ibu_hamil&tgl_lahir=1995-07-01&nama=%20siti%20aminah')->json('data'));
    }

    public function test_migrasi_backfill_riwayat_untuk_sasaran_tanpa_riwayat()
    {
        // D1: DB yang sudah berisi data sebelum tabel riwayat dibuat.
        $balita = Balita::factory()->create(['posyandu_id' => $this->posA->id]);
        RiwayatPosyanduSasaran::query()->delete();

        $migrasi = require database_path('migrations/2026_10_15_100000_add_alasan_hapus_and_backfill_riwayat_posyandu.php');
        $migrasi->down();
        $migrasi->up();

        $this->assertTrue(Schema::hasColumn('balitas', 'alasan_hapus'));
        $this->assertSame([[$this->posA->id, Carbon::parse($balita->created_at)->toDateString(), null]], $this->riwayat($balita));
    }
}
