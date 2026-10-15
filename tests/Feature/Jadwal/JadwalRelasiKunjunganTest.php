<?php

namespace Tests\Feature\Jadwal;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Kehamilan;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\KunjunganNifas;
use App\Models\Nagari;
use App\Models\Posyandu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Relasi sesi ke ketiga jenis kunjungan (dulu nifas belum punya relasi di model). */
class JadwalRelasiKunjunganTest extends TestCase
{
    use RefreshDatabase;

    public function test_sesi_memiliki_relasi_ke_kunjungan_balita_bumil_dan_nifas()
    {
        $posyandu = Posyandu::factory()->create(['nagari_id' => Nagari::factory()->create()->id]);
        $sesi = JadwalPosyandu::create(['posyandu_id' => $posyandu->id, 'tanggal_sesi' => '2026-10-15', 'status_acc' => 'disetujui', 'status' => 'selesai']);
        $sesiLain = JadwalPosyandu::create(['posyandu_id' => $posyandu->id, 'tanggal_sesi' => '2026-09-15', 'status_acc' => 'disetujui', 'status' => 'selesai']);

        $balita = Balita::factory()->create(['posyandu_id' => $posyandu->id]);
        $ibu = IbuHamil::factory()->create(['posyandu_id' => $posyandu->id, 'nagari_id' => $posyandu->nagari_id]);
        $hamil = Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 2, 'hpht' => '2026-03-01', 'status' => 'aktif', 'kepemilikan_buku_kia' => 1]);
        $nifas = Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => '2025-01-01', 'status' => 'selesai', 'tanggal_selesai' => '2026-10-01', 'kepemilikan_buku_kia' => 1]);

        $kb = KunjunganBalita::create(['balita_id' => $balita->id, 'jadwal_posyandu_id' => $sesi->id, 'tgl_kunjungan' => '2026-10-15', 'status_pelayanan' => 'mangkir']);
        $ka = KunjunganBumil::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_id' => $hamil->id, 'jadwal_posyandu_id' => $sesi->id, 'tanggal_anc' => '2026-10-15', 'status_pelayanan' => 'mangkir']);
        $kn = KunjunganNifas::create(['kehamilan_id' => $nifas->id, 'jadwal_posyandu_id' => $sesi->id, 'tanggal_kunjungan' => '2026-10-15', 'status_pelayanan' => 'mangkir']);
        KunjunganNifas::create(['kehamilan_id' => $nifas->id, 'jadwal_posyandu_id' => $sesiLain->id, 'tanggal_kunjungan' => '2026-09-15', 'status_pelayanan' => 'mangkir']);

        $sesi = JadwalPosyandu::withoutGlobalScopes()->find($sesi->id);
        $this->assertSame([$kb->id], $sesi->kunjunganBalitas()->withoutGlobalScopes()->pluck('id')->all());
        $this->assertSame([$ka->id], $sesi->kunjunganBumils()->withoutGlobalScopes()->pluck('id')->all());
        $this->assertSame([$kn->id], $sesi->kunjunganNifas()->withoutGlobalScopes()->pluck('id')->all());
    }
}
