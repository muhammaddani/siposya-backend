<?php

namespace Tests\Feature\Exports;

use App\Exports\BalitaIdentitasExport;
use App\Exports\BumilIdentitasExport;
use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\Kehamilan;
use App\Models\Nagari;
use App\Models\Posyandu;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * BE5#7 (keputusan pengguna): ekspor identitas bulan X memuat sasaran yang didaftarkan di bulan X
 * (created_at), KECUALI yang sudah dihapus pada atau sebelum akhir bulan X (mis. salah input).
 * Yang dihapus sesudah bulan X (lulus/mutasi belakangan) tetap ikut, agar ekspor ulang konsisten.
 */
class IdentitasExportQueryTest extends TestCase
{
    use RefreshDatabase;

    private Posyandu $posyandu;

    protected function setUp(): void
    {
        parent::setUp();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => Nagari::factory()->create()->id]);
    }

    /** Buat record terdaftar 5 Maret 2026, lalu (opsional) dihapus pada tanggal tertentu. */
    private function terdaftarMaret($model, ?string $dihapusPada)
    {
        $model->forceFill(['created_at' => Carbon::parse('2026-03-05 09:00:00')])->saveQuietly();
        // Riwayat keanggotaan dimulai pada tanggal pendaftaran (seperti di produksi).
        $model->riwayatPosyandu()->update(['mulai' => '2026-03-05']);
        if ($dihapusPada) {
            $model->forceFill(['deleted_at' => Carbon::parse($dihapusPada)])->saveQuietly();
        }

        return $model;
    }

    public function test_identitas_balita_membuang_yang_dihapus_sampai_akhir_bulan()
    {
        $aktif = $this->terdaftarMaret(Balita::factory()->create(['posyandu_id' => $this->posyandu->id]), null);
        $salahInput = $this->terdaftarMaret(Balita::factory()->create(['posyandu_id' => $this->posyandu->id]), '2026-03-07 10:00:00');
        $hapusAkhirBulan = $this->terdaftarMaret(Balita::factory()->create(['posyandu_id' => $this->posyandu->id]), '2026-03-31 23:59:00');
        $lulusAgustus = $this->terdaftarMaret(Balita::factory()->create(['posyandu_id' => $this->posyandu->id]), '2026-08-01 08:00:00');

        $ids = (new BalitaIdentitasExport(3, 2026, $this->posyandu->id))->query()->pluck('id');

        $this->assertEqualsCanonicalizing([$aktif->id, $lulusAgustus->id], $ids->all());
        $this->assertNotContains($salahInput->id, $ids);
        $this->assertNotContains($hapusAkhirBulan->id, $ids);
    }

    public function test_identitas_bumil_membuang_yang_dihapus_sampai_akhir_bulan()
    {
        $buat = function (?string $dihapusPada) {
            $ibu = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
            Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'status' => 'aktif', 'hpht' => '2026-01-10', 'kepemilikan_buku_kia' => 1]);

            return $this->terdaftarMaret($ibu, $dihapusPada);
        };
        $aktif = $buat(null);
        $salahInput = $buat('2026-03-07 10:00:00');
        $dihapusBelakangan = $buat('2026-09-01 08:00:00');

        $ids = (new BumilIdentitasExport(3, 2026, $this->posyandu->id))->query()->pluck('id');

        $this->assertEqualsCanonicalizing([$aktif->id, $dihapusBelakangan->id], $ids->all());
        $this->assertNotContains($salahInput->id, $ids);
    }
}
