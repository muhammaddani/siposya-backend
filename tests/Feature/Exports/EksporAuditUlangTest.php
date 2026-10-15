<?php

namespace Tests\Feature\Exports;

use App\Exports\BalitaIdentitasExport;
use App\Exports\BalitaUkurExport;
use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Audit ulang 2026-10-15, kelompok 5: ekspor & audit log (keputusan pengguna, D6). */
class EksporAuditUlangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $nagari = Nagari::factory()->create();
        $this->posA = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->posB = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->sesiA = JadwalPosyandu::create(['posyandu_id' => $this->posA->id, 'tanggal_sesi' => '2026-08-10', 'status_acc' => 'disetujui', 'status' => 'selesai']);
        $this->sesiB = JadwalPosyandu::create(['posyandu_id' => $this->posB->id, 'tanggal_sesi' => '2026-08-25', 'status_acc' => 'disetujui', 'status' => 'selesai']);
    }

    private function datang(Balita $balita, JadwalPosyandu $sesi): KunjunganBalita
    {
        return KunjunganBalita::create([
            'balita_id' => $balita->id, 'jadwal_posyandu_id' => $sesi->id, 'tgl_kunjungan' => $sesi->tanggal_sesi,
            'status_pelayanan' => 'selesai', 'jenis_kunjungan' => 'posyandu', 'berat' => 9, 'tinggi' => 75, 'cara_ukur' => 'terlentang',
        ]);
    }

    private function nikEkspor(int $posyanduId): array
    {
        $export = new BalitaUkurExport(8, 2026, $posyanduId);

        return $export->query()->get()->map(fn ($k) => $export->map($k)[1])->all();
    }

    public function test_ekspor_ukur_memakai_posyandu_kunjungan_terakhir_dan_membuang_data_dobel()
    {
        // Anak pindah: dilayani di A (10 Agu) lalu B (25 Agu) -> hanya di ekspor B.
        $pindah = Balita::factory()->create(['posyandu_id' => $this->posA->id, 'tgl_lahir' => '2025-01-01']);
        $this->datang($pindah, $this->sesiA);
        $this->datang($pindah, $this->sesiB);
        // Anak meninggal setelah dilayani di A: tetap diekspor A.
        $meninggal = Balita::factory()->create(['posyandu_id' => $this->posA->id, 'tgl_lahir' => '2025-02-01']);
        $this->datang($meninggal, $this->sesiA);
        $meninggal->forceFill(['alasan_hapus' => 'meninggal', 'deleted_at' => '2026-08-20'])->saveQuietly();
        // Data dobel: tidak diekspor.
        $dobel = Balita::factory()->create(['posyandu_id' => $this->posA->id, 'tgl_lahir' => '2025-03-01']);
        $this->datang($dobel, $this->sesiA);
        $dobel->forceFill(['alasan_hapus' => 'dobel', 'deleted_at' => '2026-09-02'])->saveQuietly();

        $this->assertEqualsCanonicalizing([$meninggal->nik], $this->nikEkspor($this->posA->id));
        $this->assertEqualsCanonicalizing([$pindah->nik], $this->nikEkspor($this->posB->id));
    }

    public function test_ekspor_identitas_bulan_lampau_tidak_berubah_setelah_sasaran_dipulihkan()
    {
        // Didaftarkan & dihapus (pindah) di Maret, dipulihkan Juni: ekspor ulang Maret tetap tanpa anak itu.
        $kaderB = User::factory()->create(['role' => 'kader']);
        $kaderB->posyandus()->attach($this->posB->id);
        Carbon::setTestNow('2026-03-05 09:00');
        $anak = Balita::factory()->create(['posyandu_id' => $this->posA->id, 'tgl_lahir' => '2025-06-01']);
        Carbon::setTestNow('2026-03-20 09:00');
        $anak->forceFill(['alasan_hapus' => 'pindah'])->save();
        $anak->delete();
        $this->assertSame([], (new BalitaIdentitasExport(3, 2026, $this->posA->id))->query()->pluck('id')->all());

        Carbon::setTestNow('2026-06-05 09:00');
        $this->actingAs($kaderB, 'sanctum')->postJson('/api/v1/sasaran/balita/restore-mutasi', ['nik' => $anak->nik, 'posyandu_id' => $this->posB->id])->assertOk();

        $this->assertSame([], (new BalitaIdentitasExport(3, 2026, $this->posA->id))->query()->pluck('id')->all());
        Carbon::setTestNow();
    }

    public function test_audit_log_nagari_menampilkan_nama_nagari()
    {
        // D6: dulu memakai kolom `nama` yang tidak ada.
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = Nagari::factory()->create(['nama_nagari' => 'Nagari Uji Audit']);
        $nagari->update(['nama_nagari' => 'Nagari Uji Audit Baru']);

        $log = collect($this->actingAs($admin, 'sanctum')->getJson('/api/v1/audit-log?subject_type=nagari')->assertOk()->json('data') ?? [])
            ->firstWhere('subject_id', $nagari->id);
        $this->assertNotNull($log);
        $this->assertSame('Nagari Uji Audit Baru', $log['identitas_sasaran']);
    }
}
