<?php

namespace Tests\Feature\Api\Jadwal;

use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\Posyandu;
use App\Models\Nagari;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalMonitoringMpasiControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);

        $this->koorGizi = User::factory()->create(['role' => 'koordinator_gizi']);
        $this->kepalaPuskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);
        $this->petugasGizi = User::factory()->create(['role' => 'petugas_gizi']);
        
        $this->jadwalPosyandu = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => $this->tanggalTriwulanBerikutnya(5),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);
    }

    public function test_koordinator_gizi_can_store_jadwal_mpasi()
    {
        $payload = [
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'petugas' => [$this->petugasGizi->id],
        ];

        $response = $this->actingAs($this->koorGizi, 'sanctum')
                         ->postJson('/api/v1/jadwal-mpasi', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.jadwal_posyandu_id', $this->jadwalPosyandu->id)
                 ->assertJsonPath('data.status_acc', 'menunggu');

        $this->assertDatabaseHas('jadwal_monitoring_mpasis', [
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'menunggu'
        ]);
    }

    public function test_kepala_puskesmas_can_approve_jadwal_mpasi()
    {
        $jadwalMpasi = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'menunggu',
            'created_by' => $this->koorGizi->id,
        ]);
        
        $jadwalMpasi->petugas()->attach($this->petugasGizi->id);

        $payload = [
            'status_acc' => 'disetujui',
        ];

        $response = $this->actingAs($this->kepalaPuskesmas, 'sanctum')
                         ->patchJson('/api/v1/jadwal-mpasi/' . $jadwalMpasi->id . '/approve', $payload);

        $response->assertStatus(200)
                 ->assertJsonPath('data.status_acc', 'disetujui');

        $this->assertDatabaseHas('jadwal_monitoring_mpasis', [
            'id' => $jadwalMpasi->id,
            'status_acc' => 'disetujui'
        ]);
    }
    
    public function test_koordinator_gizi_can_destroy_jadwal_mpasi()
    {
        $jadwalMpasi = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'menunggu',
            'created_by' => $this->koorGizi->id,
        ]);

        $response = $this->actingAs($this->koorGizi, 'sanctum')
                         ->deleteJson('/api/v1/jadwal-mpasi/' . $jadwalMpasi->id);

        $response->assertStatus(200);

        $this->assertSoftDeleted('jadwal_monitoring_mpasis', [
            'id' => $jadwalMpasi->id
        ]);
    }

    public function test_can_get_all_jadwal_mpasi()
    {
        $jadwalMpasi = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'disetujui',
            'created_by' => $this->koorGizi->id,
        ]);

        $response = $this->actingAs($this->petugasGizi, 'sanctum')
                         ->getJson('/api/v1/jadwal-mpasi');

        $response->assertStatus(200);
    }

    public function test_koordinator_gizi_can_update_jadwal_mpasi()
    {
        $jadwalMpasi = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'menunggu',
            'created_by' => $this->koorGizi->id,
        ]);

        $payload = [
            'petugas' => [$this->petugasGizi->id],
        ];

        $response = $this->actingAs($this->koorGizi, 'sanctum')
                         ->putJson('/api/v1/jadwal-mpasi/' . $jadwalMpasi->id, $payload);

        $response->assertStatus(200);

        $this->assertDatabaseHas('jadwal_mpasi_petugas', [
            'jadwal_mpasi_id' => $jadwalMpasi->id,
            'user_id' => $this->petugasGizi->id
        ]);
    }

    public function test_update_jadwal_mpasi_gagal_jika_sudah_disetujui()
    {
        $jadwalMpasi = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'disetujui',
            'created_by' => $this->koorGizi->id,
        ]);

        $payload = [
            'petugas' => [$this->petugasGizi->id],
        ];

        $response = $this->actingAs($this->koorGizi, 'sanctum')
                         ->putJson('/api/v1/jadwal-mpasi/' . $jadwalMpasi->id, $payload);

        $response->assertStatus(422);
    }

    public function test_store_jadwal_mpasi_gagal_jika_validasi_kosong()
    {
        $response = $this->actingAs($this->koorGizi, 'sanctum')->postJson('/api/v1/jadwal-mpasi', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['jadwal_posyandu_id']);
    }

    public function test_approve_jadwal_mpasi_gagal_jika_tanpa_petugas()
    {
        $jadwalMpasi = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'menunggu',
            'created_by' => $this->koorGizi->id,
        ]);

        $payload = [
            'status_acc' => 'disetujui',
        ];

        $response = $this->actingAs($this->kepalaPuskesmas, 'sanctum')
                         ->patchJson('/api/v1/jadwal-mpasi/' . $jadwalMpasi->id . '/approve', $payload);

        $response->assertStatus(422);
    }

    public function test_destroy_jadwal_mpasi_gagal_jika_sudah_disetujui()
    {
        $jadwalMpasi = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'disetujui',
            'created_by' => $this->koorGizi->id,
        ]);

        $response = $this->actingAs($this->koorGizi, 'sanctum')
                         ->deleteJson('/api/v1/jadwal-mpasi/' . $jadwalMpasi->id);

        $response->assertStatus(422);
    }

    public function test_role_selain_koor_gizi_ditolak_membuat_jadwal_mpasi()
    {
        $bidan = User::factory()->create(['role' => 'bidan']);
        
        $payload = [
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'petugas' => [$this->petugasGizi->id],
        ];

        $response = $this->actingAs($bidan, 'sanctum')
                         ->postJson('/api/v1/jadwal-mpasi', $payload);

        $response->assertStatus(403);
    }

    public function test_visibilitas_jadwal_mpasi_petugas_gizi_hanya_melihat_penugasan_disetujui()
    {
        $petugasGiziLain = User::factory()->create(['role' => 'petugas_gizi']);

        // Jadwal MPASI 1: Disetujui & ditugaskan ke petugasGizi
        $jadwalMpasi1 = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'disetujui',
            'created_by' => $this->koorGizi->id,
        ]);
        $jadwalMpasi1->petugas()->attach($this->petugasGizi->id);

        // Jadwal Posyandu 2 untuk jadwal MPASI 2
        $jadwalPosyandu2 = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => $this->tanggalTriwulanBerikutnya(20),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);

        // Jadwal MPASI 2: Menunggu & ditugaskan ke petugasGizi
        $jadwalMpasi2 = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $jadwalPosyandu2->id,
            'status_acc' => 'menunggu',
            'created_by' => $this->koorGizi->id,
        ]);
        $jadwalMpasi2->petugas()->attach($this->petugasGizi->id);

        // Petugas Gizi yang ditugaskan hanya melihat yang disetujui (Jadwal 1)
        $responseAssigned = $this->actingAs($this->petugasGizi, 'sanctum')->getJson('/api/v1/jadwal-mpasi');
        $responseAssigned->assertStatus(200)
                         ->assertJsonCount(1, 'data')
                         ->assertJsonPath('data.0.id', $jadwalMpasi1->id);

        // Petugas Gizi lain yang tidak ditugaskan tidak melihat apapun
        $responseOther = $this->actingAs($petugasGiziLain, 'sanctum')->getJson('/api/v1/jadwal-mpasi');
        $responseOther->assertStatus(200)
                      ->assertJsonCount(0, 'data');

        // Koordinator Gizi melihat kedua jadwal (termasuk status menunggu)
        $responseKoor = $this->actingAs($this->koorGizi, 'sanctum')->getJson('/api/v1/jadwal-mpasi');
        $responseKoor->assertStatus(200)
                     ->assertJsonCount(2, 'data');
    }

    public function test_store_jadwal_mpasi_gagal_jika_sudah_ada_jadwal_di_triwulan_yang_sama()
    {
        // Jadwal MPASI pertama sudah dibuat di kuartal/triwulan ini
        $jadwalMpasiAwal = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'status_acc' => 'menunggu',
            'created_by' => $this->koorGizi->id,
        ]);
        $jadwalMpasiAwal->petugas()->attach($this->petugasGizi->id);

        // Buat sesi posyandu kedua di bulan yang masih dalam 1 triwulan yang sama
        $jadwalPosyanduKedua = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => $this->tanggalTriwulanBerikutnya(10),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);

        $payload = [
            'jadwal_posyandu_id' => $jadwalPosyanduKedua->id,
            'petugas' => [$this->petugasGizi->id],
        ];

        $response = $this->actingAs($this->koorGizi, 'sanctum')->postJson('/api/v1/jadwal-mpasi', $payload);
        $response->assertStatus(422);
        $this->assertStringContainsString('sudah memiliki jadwal MPASI di Triwulan', $response->json('message'));
    }

    public function test_jadwal_mpasi_boleh_di_bulan_mana_pun_dalam_triwulan()
    {
        // Monitoring MPASI tidak dikunci ke Maret/Juni/September/Desember; cukup sekali per triwulan.
        $jadwalInduk = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->startOfQuarter()->addQuarter()->addDays(4)->format('Y-m-d'), // bulan ke-1 triwulan
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
        ]);

        $id = $this->actingAs($this->koorGizi, 'sanctum')->postJson('/api/v1/jadwal-mpasi', [
            'jadwal_posyandu_id' => $jadwalInduk->id,
            'petugas' => [$this->petugasGizi->id],
        ])->assertStatus(201)->json('data.id');

        $this->actingAs($this->kepalaPuskesmas, 'sanctum')
             ->patchJson('/api/v1/jadwal-mpasi/' . $id . '/approve', ['status_acc' => 'disetujui'])
             ->assertOk();

        $this->assertDatabaseHas('jadwal_monitoring_mpasis', ['id' => $id, 'status_acc' => 'disetujui']);
    }

    public function test_persetujuan_mpasi_tidak_bisa_dibatalkan_setelah_sesi_induk_berjalan()
    {
        // FE4-ops#4/M20: sebelumnya MPASI yang sesinya aktif/selesai bisa diubah menjadi 'ditolak'.
        foreach (['aktif', 'selesai'] as $statusSesi) {
            $this->jadwalPosyandu->update(['status' => $statusSesi]);
            $jadwalMpasi = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $this->jadwalPosyandu->id, 'status_acc' => 'disetujui']);
            $jadwalMpasi->petugas()->attach($this->petugasGizi->id);

            $this->actingAs($this->kepalaPuskesmas, 'sanctum')
                 ->patchJson('/api/v1/jadwal-mpasi/' . $jadwalMpasi->id . '/approve', ['status_acc' => 'ditolak', 'alasan_penolakan' => 'Batal'])
                 ->assertStatus(422);

            $this->assertDatabaseHas('jadwal_monitoring_mpasis', ['id' => $jadwalMpasi->id, 'status_acc' => 'disetujui']);
            $jadwalMpasi->forceDelete();
        }
    }

    public function test_approve_jadwal_mpasi_ditolak_jika_jadwal_induk_sudah_lewat()
    {
        $this->jadwalPosyandu->update(['tanggal_sesi' => now()->subDay()->toDateString()]);
        $jadwalMpasi = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $this->jadwalPosyandu->id, 'status_acc' => 'menunggu']);
        $jadwalMpasi->petugas()->attach($this->petugasGizi->id);

        $this->actingAs($this->kepalaPuskesmas, 'sanctum')
             ->patchJson('/api/v1/jadwal-mpasi/' . $jadwalMpasi->id . '/approve', ['status_acc' => 'disetujui'])
             ->assertStatus(422)
             ->assertJsonPath('message', 'Tanggal jadwal induk sudah lewat. Jadwal MPASI tidak dapat disetujui.');
    }

    public function test_jadwal_induk_dengan_jadwal_mpasi_boleh_dipindah_ke_bulan_lain()
    {
        $koorImunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $jadwalInduk = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->startOfQuarter()->addQuarters(2)->addDays(9)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
        ]);
        $jadwalMpasi = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $jadwalInduk->id, 'status_acc' => 'ditolak', 'alasan_penolakan' => 'Bentrok']);

        // Ke bulan ke-2 triwulan yang sama: tidak ada jadwal MPASI lain di triwulan itu.
        $tanggalBaru = now()->startOfQuarter()->addQuarters(2)->addMonth()->addDays(9)->format('Y-m-d');
        $this->actingAs($koorImunisasi, 'sanctum')->putJson('/api/v1/jadwal-posyandu/' . $jadwalInduk->id, [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => $tanggalBaru,
            'petugas' => [],
        ])->assertOk();

        // Persetujuan MPASI diulang karena tanggal induk berubah.
        $this->assertDatabaseHas('jadwal_monitoring_mpasis', ['id' => $jadwalMpasi->id, 'status_acc' => 'menunggu', 'alasan_penolakan' => null]);
    }

    public function test_jadwal_induk_dengan_jadwal_mpasi_tidak_bisa_dipindah_ke_triwulan_yang_sudah_punya_jadwal_mpasi()
    {
        // Posyandu ini sudah punya jadwal MPASI di triwulan berikutnya (sesi setUp).
        JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $this->jadwalPosyandu->id, 'status_acc' => 'menunggu']);
        $koorImunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $bulanPertamaTriwulan = now()->startOfQuarter()->addQuarter()->addDays(9)->format('Y-m-d');

        // (a) Pindah tanggal dari triwulan lain ke triwulan tersebut.
        $dariTriwulanLain = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->startOfQuarter()->addQuarters(2)->addDays(9)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
        ]);
        JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $dariTriwulanLain->id, 'status_acc' => 'menunggu']);

        $response = $this->actingAs($koorImunisasi, 'sanctum')->putJson('/api/v1/jadwal-posyandu/' . $dariTriwulanLain->id, [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => $bulanPertamaTriwulan,
            'petugas' => [],
        ]);
        $response->assertStatus(422);
        $this->assertStringContainsString('sudah memiliki jadwal MPASI lain di Triwulan', $response->json('message'));

        // (b) Pindah posyandu: sesi posyandu lain di triwulan yang sama dipindah ke posyandu ini.
        $posyanduLain = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);
        $dariPosyanduLain = JadwalPosyandu::create([
            'posyandu_id' => $posyanduLain->id,
            'tanggal_sesi' => $bulanPertamaTriwulan,
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
        ]);
        JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $dariPosyanduLain->id, 'status_acc' => 'menunggu']);

        $this->actingAs($koorImunisasi, 'sanctum')->putJson('/api/v1/jadwal-posyandu/' . $dariPosyanduLain->id, [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => $bulanPertamaTriwulan,
            'petugas' => [],
        ])->assertStatus(422);

        $this->assertDatabaseHas('jadwal_posyandus', ['id' => $dariPosyanduLain->id, 'posyandu_id' => $posyanduLain->id]);
    }

    public function test_hari_terakhir_triwulan_tetap_dihitung_dalam_triwulan()
    {
        // SQLite menyimpan tanggal sebagai 'Y-m-d 00:00:00'; perbandingan string dengan 'Y-m-d'
        // dulu melewatkan hari terakhir triwulan.
        $akhirTriwulan = now()->startOfQuarter()->addQuarter()->endOfQuarter()->format('Y-m-d');
        $this->jadwalPosyandu->update(['tanggal_sesi' => $akhirTriwulan]);
        JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $this->jadwalPosyandu->id, 'status_acc' => 'menunggu']);

        $this->assertTrue(JadwalMonitoringMpasi::diTriwulanYangSama($this->posyandu->id, $akhirTriwulan)->exists());
    }

    public function test_satu_jadwal_posyandu_hanya_boleh_punya_satu_jadwal_mpasi()
    {
        JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $this->jadwalPosyandu->id, 'status_acc' => 'menunggu']);

        $response = $this->actingAs($this->koorGizi, 'sanctum')->postJson('/api/v1/jadwal-mpasi', [
            'jadwal_posyandu_id' => $this->jadwalPosyandu->id,
            'petugas' => [$this->petugasGizi->id],
        ]);

        $response->assertStatus(422);
        $this->assertSame(1, JadwalMonitoringMpasi::where('jadwal_posyandu_id', $this->jadwalPosyandu->id)->count());
    }

    public function test_persetujuan_mpasi_ditolak_jika_sudah_ada_mpasi_disetujui_di_triwulan_yang_sama()
    {
        // Pengganti placeholder e2e M5B-15.
        $mpasiDisetujui = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $this->jadwalPosyandu->id, 'status_acc' => 'disetujui']);
        $sesiLain = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => $this->tanggalTriwulanBerikutnya(20),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
        ]);
        $mpasiKedua = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $sesiLain->id, 'status_acc' => 'menunggu']);
        $mpasiKedua->petugas()->attach($this->petugasGizi->id);

        $response = $this->actingAs($this->kepalaPuskesmas, 'sanctum')
             ->patchJson('/api/v1/jadwal-mpasi/' . $mpasiKedua->id . '/approve', ['status_acc' => 'disetujui']);

        $response->assertStatus(422);
        $this->assertStringContainsString('jadwal ganda', $response->json('message'));
        $this->assertNotNull($mpasiDisetujui->fresh());
    }
}
