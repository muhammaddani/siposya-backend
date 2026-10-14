<?php

namespace Tests\Feature\Sasaran;

use App\Exports\BalitaIdentitasExport;
use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\RiwayatPosyanduSasaran;
use App\Models\User;
use App\Services\System\SasaranGraduationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Riwayat keanggotaan posyandu (keputusan pengguna 2026-10-14): hanya berubah saat posyandu_id
 * berubah; hapus & lulus tidak menyentuhnya. Dipakai untuk S dasbor dan posyandu pendaftaran
 * pada ekspor identitas.
 */
class RiwayatPosyanduSasaranTest extends TestCase
{
    use RefreshDatabase;

    private Posyandu $posyanduA;

    private Posyandu $posyanduB;

    protected function setUp(): void
    {
        parent::setUp();
        $nagari = Nagari::factory()->create();
        $this->posyanduA = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->posyanduB = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
    }

    /** @return array<int, array{posyandu: int, mulai: string, selesai: ?string}> */
    private function riwayat($sasaran): array
    {
        return RiwayatPosyanduSasaran::where('sasaran_type', $sasaran::class)->where('sasaran_id', $sasaran->id)
            ->orderBy('id')->get()
            ->map(fn ($r) => ['posyandu' => $r->posyandu_id, 'mulai' => $r->mulai->toDateString(), 'selesai' => $r->selesai?->toDateString()])
            ->all();
    }

    public function test_pendaftaran_membuka_riwayat_sejak_tanggal_daftar()
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyanduA->id, 'created_at' => '2026-03-05 09:00:00']);
        $ibu = IbuHamil::factory()->create(['posyandu_id' => $this->posyanduB->id, 'created_at' => '2026-04-01 09:00:00']);

        $this->assertSame([['posyandu' => $this->posyanduA->id, 'mulai' => '2026-03-05', 'selesai' => null]], $this->riwayat($balita));
        $this->assertSame([['posyandu' => $this->posyanduB->id, 'mulai' => '2026-04-01', 'selesai' => null]], $this->riwayat($ibu));
    }

    public function test_ubah_posyandu_menutup_baris_lama_dan_membuka_baris_baru()
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyanduA->id, 'created_at' => '2026-03-05 09:00:00']);

        $this->travelTo('2026-06-10 10:00:00');
        $balita->update(['nama_anak' => 'Hanya ubah nama']); // bukan perubahan posyandu
        $balita->update(['posyandu_id' => $this->posyanduB->id]);
        $this->travelBack();

        $this->assertSame([
            ['posyandu' => $this->posyanduA->id, 'mulai' => '2026-03-05', 'selesai' => '2026-06-10'],
            ['posyandu' => $this->posyanduB->id, 'mulai' => '2026-06-10', 'selesai' => null],
        ], $this->riwayat($balita));
    }

    public function test_hapus_dan_lulus_tidak_mengubah_riwayat()
    {
        $dihapus = Balita::factory()->create(['posyandu_id' => $this->posyanduA->id, 'created_at' => '2026-03-05 09:00:00']);
        $dihapus->delete();

        $lulus = Balita::factory()->create([
            'posyandu_id' => $this->posyanduA->id,
            'created_at' => '2021-01-05 09:00:00',
            'tgl_lahir' => Balita::batasLahirKelulusan()->subDay()->toDateString(),
        ]);
        app(SasaranGraduationService::class)->executeGraduation();

        $this->assertSoftDeleted('balitas', ['id' => $lulus->id]);
        $this->assertSame([['posyandu' => $this->posyanduA->id, 'mulai' => '2026-03-05', 'selesai' => null]], $this->riwayat($dihapus));
        $this->assertSame([['posyandu' => $this->posyanduA->id, 'mulai' => '2021-01-05', 'selesai' => null]], $this->riwayat($lulus));
    }

    public function test_restore_mutasi_lewat_api_mencatat_perpindahan()
    {
        $bidanB = User::factory()->create(['role' => 'bidan']);
        $bidanB->posyandus()->attach($this->posyanduB->id);
        $balita = Balita::factory()->create([
            'posyandu_id' => $this->posyanduA->id,
            'created_at' => '2026-03-05 09:00:00',
            'tgl_lahir' => Carbon::today()->subMonths(10)->toDateString(),
        ]);
        $balita->delete(); // pindah keluar dari A

        $this->actingAs($bidanB, 'sanctum')->postJson('/api/v1/sasaran/balita/restore-mutasi', [
            'nik' => $balita->nik, 'posyandu_id' => $this->posyanduB->id,
        ])->assertStatus(200);

        $hariIni = Carbon::today()->toDateString();
        $this->assertSame([
            ['posyandu' => $this->posyanduA->id, 'mulai' => '2026-03-05', 'selesai' => $hariIni],
            ['posyandu' => $this->posyanduB->id, 'mulai' => $hariIni, 'selesai' => null],
        ], $this->riwayat($balita));
    }

    public function test_ekspor_identitas_tetap_di_posyandu_pendaftaran_setelah_mutasi()
    {
        // Didaftarkan di A pada Maret, lalu dimutasi ke B pada Juni. Ekspor ulang Maret tidak berubah.
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyanduA->id, 'created_at' => '2026-03-05 09:00:00']);
        $this->travelTo('2026-06-10 10:00:00');
        $balita->update(['posyandu_id' => $this->posyanduB->id]);
        $this->travelBack();

        $this->assertContains($balita->id, (new BalitaIdentitasExport(3, 2026, $this->posyanduA->id))->query()->pluck('id'));
        $this->assertNotContains($balita->id, (new BalitaIdentitasExport(3, 2026, $this->posyanduB->id))->query()->pluck('id'));
        // Pelaporan anak pindahan di B dilakukan di SIGIZI, bukan lewat ekspor identitas SIPOSYA.
        $this->assertNotContains($balita->id, (new BalitaIdentitasExport(6, 2026, $this->posyanduB->id))->query()->pluck('id'));
    }
}
