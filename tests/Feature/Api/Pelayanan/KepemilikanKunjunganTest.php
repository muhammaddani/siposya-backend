<?php

namespace Tests\Feature\Api\Pelayanan;

use App\Exports\BalitaUkurExport;
use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\AntreanService;
use App\Services\DashboardService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Riwayat kunjungan milik posyandu TEMPAT LAYANAN (posyandu jadwal sesi), bukan posyandu
 * sasaran saat ini. Posyandu baru hanya boleh MEMBACA riwayat lama (kesinambungan KMS).
 *
 * Skenario: balita berkunjung di Posyandu A bulan lalu, lalu pindah ke Posyandu B.
 */
class KepemilikanKunjunganTest extends TestCase
{
    use RefreshDatabase;

    private Posyandu $posyanduA;

    private Posyandu $posyanduB;

    private User $bidanA;

    private User $bidanB;

    private Balita $balita;

    private KunjunganBalita $kunjunganLama;

    private Carbon $tanggalSesi;

    protected function setUp(): void
    {
        parent::setUp();

        $nagari = Nagari::factory()->create();
        $this->posyanduA = Posyandu::factory()->create(['nagari_id' => $nagari->id, 'nama_posyandu' => 'Posyandu Anggrek']);
        $this->posyanduB = Posyandu::factory()->create(['nagari_id' => $nagari->id, 'nama_posyandu' => 'Posyandu Bougenville']);

        $this->bidanA = User::factory()->create(['role' => 'bidan']);
        $this->bidanA->posyandus()->attach($this->posyanduA->id);
        $this->bidanB = User::factory()->create(['role' => 'bidan']);
        $this->bidanB->posyandus()->attach($this->posyanduB->id);

        $this->tanggalSesi = Carbon::today()->subMonthNoOverflow()->startOfMonth()->addDays(9);
        $sesiA = JadwalPosyandu::create([
            'posyandu_id' => $this->posyanduA->id,
            'tanggal_sesi' => $this->tanggalSesi->toDateString(),
            'status_acc' => 'disetujui',
            'status' => 'selesai',
        ]);

        $this->balita = Balita::factory()->create(['posyandu_id' => $this->posyanduA->id, 'tgl_lahir' => Carbon::today()->subMonths(14)->toDateString()]);
        $this->kunjunganLama = KunjunganBalita::create([
            'balita_id' => $this->balita->id,
            'jadwal_posyandu_id' => $sesiA->id,
            'tgl_kunjungan' => $this->tanggalSesi->toDateString(),
            'status_pelayanan' => 'selesai',
            'jenis_kunjungan' => 'posyandu',
            'berat' => 9.5,
            'tinggi' => 76,
        ]);

        // Mutasi: balita kini terdaftar di Posyandu B.
        $this->balita->update(['posyandu_id' => $this->posyanduB->id]);
    }

    public function test_posyandu_lama_tetap_bisa_membuka_kunjungan_miliknya()
    {
        $this->actingAs($this->bidanA, 'sanctum')
             ->getJson('/api/v1/kunjungan/balita/' . $this->kunjunganLama->id)
             ->assertStatus(200)
             ->assertJsonPath('data.balita.id', $this->balita->id);
    }

    public function test_posyandu_lama_yang_berhak_merevisi_kunjungan_miliknya()
    {
        $this->actingAs($this->bidanA, 'sanctum')
             ->putJson('/api/v1/kunjungan/balita/' . $this->kunjunganLama->id . '/catat')
             ->assertStatus(200);
    }

    public function test_posyandu_baru_hanya_bisa_membaca_kunjungan_lama()
    {
        $this->actingAs($this->bidanB, 'sanctum')
             ->getJson('/api/v1/kunjungan/balita/' . $this->kunjunganLama->id)
             ->assertStatus(200);

        $this->actingAs($this->bidanB, 'sanctum')
             ->putJson('/api/v1/kunjungan/balita/' . $this->kunjunganLama->id . '/catat')
             ->assertStatus(404);
    }

    public function test_riwayat_di_posyandu_baru_menampilkan_kunjungan_lama_dengan_nama_posyandunya()
    {
        $kunjungan = $this->actingAs($this->bidanB, 'sanctum')
             ->getJson('/api/v1/sasaran/balita/' . $this->balita->id . '/riwayat')
             ->assertStatus(200)
             ->json('data.kunjungans');

        $this->assertCount(1, $kunjungan);
        $this->assertSame('Posyandu Anggrek', $kunjungan[0]['jadwal_posyandu']['posyandu']['nama_posyandu']);
        // Data pribadi petugas tidak ikut terkirim.
        $this->assertArrayNotHasKey('no_hp', $kunjungan[0]['kader_pengukur'] ?? []);
    }

    public function test_ekspor_dan_dashboard_posyandu_lama_tetap_menghitung_kunjungannya()
    {
        $this->actingAs($this->bidanA, 'sanctum');

        $jumlahEkspor = (new BalitaUkurExport($this->tanggalSesi->month, $this->tanggalSesi->year, $this->posyanduA->id))->query()->count();
        $this->assertSame(1, $jumlahEkspor);

        $kinerja = (new DashboardService)->getKinerjaPosyandu(['bulan' => $this->tanggalSesi->month, 'tahun' => $this->tanggalSesi->year], $this->bidanA);
        $this->assertSame(1, $kinerja['balita']['datang_d']);
    }

    public function test_ekspor_posyandu_baru_tidak_memuat_kunjungan_lama()
    {
        $this->actingAs($this->bidanB, 'sanctum');

        $jumlahEkspor = (new BalitaUkurExport($this->tanggalSesi->month, $this->tanggalSesi->year, $this->posyanduB->id))->query()->count();
        $this->assertSame(0, $jumlahEkspor);
    }

    public function test_antrean_sesi_posyandu_lama_tetap_memuat_pengunjungnya()
    {
        // Sesi hari ini di A; anak berkunjung lalu (dalam sesi yang sama) tercatat pindah ke B.
        $sesiHariIni = JadwalPosyandu::create([
            'posyandu_id' => $this->posyanduA->id,
            'tanggal_sesi' => Carbon::today()->toDateString(),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
        ]);
        KunjunganBalita::create([
            'balita_id' => $this->balita->id,
            'jadwal_posyandu_id' => $sesiHariIni->id,
            'tgl_kunjungan' => Carbon::today()->toDateString(),
            'status_pelayanan' => 'antri_meja_3',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $antrean = app(AntreanService::class)->getAntreanByStatus('antri_meja_3', $this->bidanA, null);

        $this->assertCount(1, $antrean['balita']);
    }
}
