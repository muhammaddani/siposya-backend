<?php

namespace Tests\Feature\Api\Jadwal;

use App\Models\JadwalPosyandu;
use App\Models\Posyandu;
use App\Models\Nagari;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalPosyanduControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);

        $this->admin = User::factory()->create(['role' => 'admin']);
        
        $this->koorImunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        
        $this->kepalaPuskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);
        
        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu->id);
    }

    public function test_koordinator_imunisasi_can_store_jadwal()
    {
        $payload = [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'petugas' => [$this->bidan->id],
        ];

        $response = $this->actingAs($this->koorImunisasi, 'sanctum')
                         ->postJson('/api/v1/jadwal-posyandu', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.posyandu_id', $this->posyandu->id)
                 ->assertJsonPath('data.status_acc', 'menunggu');

        $this->assertDatabaseHas('jadwal_posyandus', [
            'posyandu_id' => $this->posyandu->id,
            'status_acc' => 'menunggu'
        ]);
    }

    public function test_kepala_puskesmas_can_approve_jadwal()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'created_by' => $this->koorImunisasi->id,
        ]);
        
        $jadwal->petugas()->attach($this->bidan->id);

        $payload = [
            'status_acc' => 'disetujui',
        ];

        $response = $this->actingAs($this->kepalaPuskesmas, 'sanctum')
                         ->patchJson('/api/v1/jadwal-posyandu/' . $jadwal->id . '/approve', $payload);

        $response->assertStatus(200)
                 ->assertJsonPath('data.status_acc', 'disetujui');

        $this->assertDatabaseHas('jadwal_posyandus', [
            'id' => $jadwal->id,
            'status_acc' => 'disetujui'
        ]);
    }

    public function test_bidan_can_start_sesi()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $payload = [
            'posyandu_id' => $this->posyandu->id,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')
                         ->postJson('/api/v1/jadwal-posyandu/start', $payload);

        $response->assertStatus(200);

        $this->assertDatabaseHas('jadwal_posyandus', [
            'id' => $jadwal->id,
            'status' => 'aktif'
        ]);
    }

    public function test_bidan_can_close_sesi()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
            'waktu_mulai' => now()->subHours(2),
            'created_by' => $this->koorImunisasi->id,
        ]);

        $payload = [
            'posyandu_id' => $this->posyandu->id,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')
                         ->postJson('/api/v1/jadwal-posyandu/close', $payload);

        $response->assertStatus(200);

        $this->assertDatabaseHas('jadwal_posyandus', [
            'id' => $jadwal->id,
            'status' => 'selesai'
        ]);
    }

    public function test_can_get_all_jadwal()
    {
        JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')->getJson('/api/v1/jadwal-posyandu');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data');
    }

    public function test_role_selain_pembuat_jadwal_ditolak_membuat_jadwal()
    {
        $kader = User::factory()->create(['role' => 'kader']);
        
        $payload = [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
        ];

        $response = $this->actingAs($kader, 'sanctum')->postJson('/api/v1/jadwal-posyandu', $payload);

        $response->assertStatus(403);
    }

    public function test_can_get_current_jadwal()
    {
        JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $response = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/jadwal-posyandu/current');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data');
    }

    public function test_koordinator_imunisasi_can_update_jadwal()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $payload = [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(10)->format('Y-m-d'),
            'petugas' => [$this->bidan->id],
        ];

        $response = $this->actingAs($this->koorImunisasi, 'sanctum')
                         ->putJson('/api/v1/jadwal-posyandu/' . $jadwal->id, $payload);

        $response->assertStatus(200)
                 ->assertJsonPath('data.tanggal_sesi', now()->addDays(10)->format('Y-m-d')); // Tanggal kalender lokal, bukan ISO UTC (FE membandingkan dengan YYYY-MM-DD)

        $this->assertDatabaseHas('jadwal_posyandus', [
            'id' => $jadwal->id,
            'tanggal_sesi' => now()->addDays(10)->format('Y-m-d 00:00:00')
        ]);
    }

    public function test_update_jadwal_gagal_jika_sudah_disetujui()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $payload = [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(10)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->koorImunisasi, 'sanctum')
                         ->putJson('/api/v1/jadwal-posyandu/' . $jadwal->id, $payload);

        $response->assertStatus(422);
    }

    public function test_koordinator_imunisasi_can_destroy_jadwal()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $response = $this->actingAs($this->koorImunisasi, 'sanctum')
                         ->deleteJson('/api/v1/jadwal-posyandu/' . $jadwal->id);

        $response->assertStatus(200);

        $this->assertSoftDeleted('jadwal_posyandus', [
            'id' => $jadwal->id
        ]);
    }

    public function test_store_jadwal_gagal_jika_validasi_kosong()
    {
        $response = $this->actingAs($this->koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['posyandu_id', 'tanggal_sesi']);
    }

    public function test_store_jadwal_gagal_jika_bulan_sama_dan_ada_jadwal()
    {
        JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $payload = [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(10)->format('Y-m-d'),
            'petugas' => [$this->bidan->id],
        ];

        $response = $this->actingAs($this->koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', $payload);

        $response->assertStatus(422);
    }

    public function test_approve_jadwal_gagal_jika_tanpa_petugas()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $payload = [
            'status_acc' => 'disetujui',
        ];

        $response = $this->actingAs($this->kepalaPuskesmas, 'sanctum')
                         ->patchJson('/api/v1/jadwal-posyandu/' . $jadwal->id . '/approve', $payload);

        $response->assertStatus(422);
    }

    public function test_start_sesi_gagal_jika_belum_disetujui()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);
        $jadwal->petugas()->attach($this->bidan->id);

        $payload = ['posyandu_id' => $this->posyandu->id];

        $response = $this->actingAs($this->bidan, 'sanctum')
                         ->postJson('/api/v1/jadwal-posyandu/start', $payload);

        $response->assertStatus(403);
    }

    public function test_destroy_jadwal_gagal_jika_sudah_disetujui()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $response = $this->actingAs($this->koorImunisasi, 'sanctum')
                         ->deleteJson('/api/v1/jadwal-posyandu/' . $jadwal->id);

        $response->assertStatus(422);
    }

    public function test_start_sesi_ditolak_jika_tidak_ditugaskan()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);
        
        $nakesLain = User::factory()->create(['role' => 'nakes']);

        $payload = ['posyandu_id' => $this->posyandu->id];

        $response = $this->actingAs($nakesLain, 'sanctum')
                         ->postJson('/api/v1/jadwal-posyandu/start', $payload);

        $response->assertStatus(403);
    }

    public function test_close_sesi_ditolak_jika_tidak_ditugaskan()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
            'created_by' => $this->koorImunisasi->id,
        ]);
        
        $nakesLain = User::factory()->create(['role' => 'nakes']);

        $payload = ['posyandu_id' => $this->posyandu->id];

        $response = $this->actingAs($nakesLain, 'sanctum')
                         ->postJson('/api/v1/jadwal-posyandu/close', $payload);

        $response->assertStatus(403);
    }

    public function test_close_sesi_gagal_jika_belum_aktif()
    {
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal', // not active yet
            'created_by' => $this->koorImunisasi->id,
        ]);
        
        $jadwal->petugas()->attach($this->bidan->id);

        $payload = ['posyandu_id' => $this->posyandu->id];

        $response = $this->actingAs($this->bidan, 'sanctum')
                         ->postJson('/api/v1/jadwal-posyandu/close', $payload);

        $response->assertStatus(404);
    }

    public function test_visibilitas_jadwal_terfilter_sesuai_peran_nakes_hanya_melihat_penugasan_disetujui()
    {
        $nakesAssigned = User::factory()->create(['role' => 'nakes']);
        $nakesUnassigned = User::factory()->create(['role' => 'nakes']);

        // Jadwal 1: Disetujui & menugaskan nakesAssigned
        $jadwal1 = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);
        $jadwal1->petugas()->attach($nakesAssigned->id);

        // Jadwal 2: Menunggu persetujuan (draft) & menugaskan nakesAssigned
        $jadwal2 = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(15)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);
        $jadwal2->petugas()->attach($nakesAssigned->id);

        // Nakes yang ditugaskan hanya melihat Jadwal 1 (karena jadwal 2 belum disetujui)
        $responseAssigned = $this->actingAs($nakesAssigned, 'sanctum')->getJson('/api/v1/jadwal-posyandu');
        $responseAssigned->assertStatus(200)
                         ->assertJsonCount(1, 'data')
                         ->assertJsonPath('data.0.id', $jadwal1->id);

        // Nakes yang tidak ditugaskan tidak melihat apapun
        $responseUnassigned = $this->actingAs($nakesUnassigned, 'sanctum')->getJson('/api/v1/jadwal-posyandu');
        $responseUnassigned->assertStatus(200)
                           ->assertJsonCount(0, 'data');
    }

    public function test_visibilitas_jadwal_bidan_hanya_melihat_jadwal_disetujui_di_posyandunya()
    {
        // Jadwal disetujui di posyandu binaan
        $jadwalSetuju = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);

        // Jadwal menunggu di posyandu binaan
        JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(15)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);

        $responseBidan = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/jadwal-posyandu');
        $responseBidan->assertStatus(200)
                      ->assertJsonCount(1, 'data')
                      ->assertJsonPath('data.0.id', $jadwalSetuju->id);
    }

    public function test_store_jadwal_gagal_jika_petugas_bentrok_di_posyandu_lain_pada_hari_sama()
    {
        $posyanduLain = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);
        $tanggalSama = now()->addDays(8)->format('Y-m-d');

        // Petugas sudah ada jadwal di posyandu lain pada tanggal tersebut
        $jadwalLain = JadwalPosyandu::create([
            'posyandu_id' => $posyanduLain->id,
            'tanggal_sesi' => $tanggalSama,
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => $this->koorImunisasi->id,
        ]);
        $jadwalLain->petugas()->attach($this->bidan->id);

        $payload = [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => $tanggalSama,
            'petugas' => [$this->bidan->id],
        ];

        $response = $this->actingAs($this->koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', $payload);
        $response->assertStatus(422);
        $this->assertStringContainsString('sudah memiliki jadwal di posyandu lain', $response->json('message'));
    }

    public function test_store_jadwal_gagal_jika_tahun_melebihi_tahun_depan()
    {
        $tahunTerlaluJauh = now()->addYears(3)->format('Y-m-d');

        $payload = [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => $tahunTerlaluJauh,
            'petugas' => [$this->bidan->id],
        ];

        $response = $this->actingAs($this->koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', $payload);
        $response->assertStatus(422);
        $this->assertStringContainsString('Batas maksimal adalah tahun depan', $response->json('message'));
    }

    public function test_daftar_jadwal_tidak_mengirim_data_pribadi_petugas()
    {
        $this->bidan->update(['nip' => '198001012000012001', 'no_hp' => '081200000001', 'alamat_lengkap' => 'Alamat rahasia']);
        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(3)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
        ]);
        $jadwal->petugas()->attach($this->bidan->id);

        $body = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/jadwal-posyandu')->assertStatus(200)->json('data.0');

        $petugas = $body['petugas'][0];
        $this->assertSame($this->bidan->id, $petugas['id']);
        $this->assertSame($this->bidan->nama_lengkap, $petugas['nama_lengkap']);
        $this->assertSame('bidan', $body['posyandu']['users'][0]['role']);
        $json = json_encode($body);
        foreach (['198001012000012001', '081200000001', 'Alamat rahasia', $this->bidan->username] as $rahasia) {
            $this->assertStringNotContainsString($rahasia, $json);
        }
    }

    public function test_tanggal_jadwal_yang_dihapus_bisa_dijadwalkan_ulang()
    {
        // Keduanya dibuat lewat endpoint yang sama agar format simpan tanggal identik
        // (di SQLite, '2026-10-26' dan '2026-10-26 00:00:00' dianggap berbeda; di PostgreSQL sama).
        $payload = [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => now()->addDays(12)->format('Y-m-d'),
            'petugas' => [$this->bidan->id],
        ];
        $id = $this->actingAs($this->koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', $payload)->assertStatus(201)->json('data.id');
        JadwalPosyandu::findOrFail($id)->delete(); // soft delete

        $this->actingAs($this->koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', $payload)->assertStatus(201);
    }

    public function test_persetujuan_ditolak_jika_sudah_ada_jadwal_disetujui_di_bulan_yang_sama()
    {
        // Pengganti placeholder e2e M5A-14.
        $tanggal = now()->addMonthNoOverflow()->startOfMonth();
        JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => $tanggal->copy()->addDays(4)->toDateString(), 'status_acc' => 'disetujui', 'status' => 'terjadwal']);
        $kedua = JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => $tanggal->copy()->addDays(14)->toDateString(), 'status_acc' => 'menunggu', 'status' => 'terjadwal']);
        $kedua->petugas()->attach($this->bidan->id);

        $response = $this->actingAs($this->kepalaPuskesmas, 'sanctum')
             ->patchJson('/api/v1/jadwal-posyandu/' . $kedua->id . '/approve', ['status_acc' => 'disetujui']);

        $response->assertStatus(422);
        $this->assertStringContainsString('jadwal ganda', $response->json('message'));
        $this->assertDatabaseHas('jadwal_posyandus', ['id' => $kedua->id, 'status_acc' => 'menunggu']);
    }
}
