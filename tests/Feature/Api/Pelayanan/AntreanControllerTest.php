<?php

namespace Tests\Feature\Api\Pelayanan;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AntreanControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->nagari = Nagari::factory()->create();
        $this->posyandu1 = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);
        $this->posyandu2 = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->kepala_puskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);
        $this->koordinator_imunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $this->koordinator_gizi = User::factory()->create(['role' => 'koordinator_gizi']);

        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->kader->posyandus()->attach($this->posyandu1->id);

        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu1->id);
        
        $this->nakes_assigned = User::factory()->create(['role' => 'nakes']);
        $this->petugas_gizi_assigned = User::factory()->create(['role' => 'petugas_gizi']);
        
        $this->nakes_unassigned = User::factory()->create(['role' => 'nakes']);

        // Jadwal hari ini Posyandu 1 (di-assign ke nakes dan petugas gizi)
        $this->jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu1->id,
            'tanggal_sesi' => Carbon::today(),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
            'created_by' => $this->admin->id,
        ]);
        $this->jadwal->petugas()->attach([$this->nakes_assigned->id, $this->petugas_gizi_assigned->id]);
        
        // Sasaran posyandu 1
        $this->balita1 = Balita::factory()->create(['posyandu_id' => $this->posyandu1->id]);
        $this->balita2 = Balita::factory()->create([
            'posyandu_id' => $this->posyandu1->id,
            'tgl_lahir' => Carbon::now()->subMonths(24)->format('Y-m-d')
        ]);
        $this->bumil1 = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu1->id]);
        $this->kehamilan1 = \App\Models\Kehamilan::create([
            'ibu_hamil_id' => $this->bumil1->id,
            'kehamilan_ke' => 1,
            'status' => 'aktif',
            'hpht' => now()->subMonths(3)->format('Y-m-d')
        ]);
        
        // Sasaran posyandu 2
        $this->balita3 = Balita::factory()->create(['posyandu_id' => $this->posyandu2->id]);
        
        // Check-in (Antrean hari ini) untuk Balita1 dan Bumil1
        KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita1->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);
        
        KunjunganBumil::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'ibu_hamil_id' => $this->bumil1->id,
            'kehamilan_id' => $this->kehamilan1->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);
    }

    // --- 1. UJI ROLE LOKAL REGULER (KADER & BIDAN) --- //
    public function test_kader_dan_bidan_bisa_lihat_antrean_posyandu_sendiri()
    {
        $roles = [$this->kader, $this->bidan];
        
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/antrean/hari-ini');
            $response->assertStatus(200)
                     ->assertJsonPath('data.total_hadir', 2)
                     ->assertJsonCount(1, 'data.balita')
                     ->assertJsonCount(1, 'data.ibu_hamil');
        }
    }

    public function test_kader_dan_bidan_gagal_lihat_antrean_posyandu_lain()
    {
        $roles = [$this->kader, $this->bidan];
        
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/antrean/hari-ini?posyandu_id=' . $this->posyandu2->id);
            $response->assertStatus(403);
        }
    }

    // --- 2. UJI ROLE LOKAL PENUGASAN (NAKES & PETUGAS GIZI) --- //
    public function test_nakes_assigned_bisa_lihat_antrean_sesuai_jadwal()
    {
        $roles = [$this->nakes_assigned, $this->petugas_gizi_assigned];
        
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/antrean/hari-ini');
            $response->assertStatus(200)
                     ->assertJsonPath('data.total_hadir', 2);
        }
    }

    public function test_nakes_unassigned_gagal_lihat_antrean_posyandu_1()
    {
        $response = $this->actingAs($this->nakes_unassigned, 'sanctum')->getJson('/api/v1/antrean/hari-ini?posyandu_id=' . $this->posyandu1->id);
        $response->assertStatus(403);
    }
    
    // --- 3. UJI ROLE GLOBAL (ADMIN, KAPUS, KOOR_IMUNISASI, KOOR_GIZI) --- //
    public function test_role_global_bisa_lihat_semua_antrean_atau_spesifik()
    {
        $roles = [
            $this->admin, 
            $this->kepala_puskesmas, 
            $this->koordinator_imunisasi, 
            $this->koordinator_gizi
        ];
        
        foreach ($roles as $roleUser) {
            // Tanpa ID Posyandu (Harus mengembalikan seluruh antrean dari semua posyandu)
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/antrean/hari-ini');
            $response->assertStatus(200)
                     ->assertJsonPath('data.total_hadir', 2) // Posyandu 1 punya 2 antrean, Posyandu 2 punya 0
                     ->assertJsonCount(1, 'data.balita');
            
            // Dengan ID Posyandu 2 (Posyandu 2 kosong antreannya)
            $response2 = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/antrean/hari-ini?posyandu_id=' . $this->posyandu2->id);
            $response2->assertStatus(200)
                      ->assertJsonPath('data.total_hadir', 0);
        }
    }

    // --- 4. UJI STATUS ANTRIAN (MANGKIR & SPESIFIK LANGKAH) --- //
    public function test_bisa_get_sasaran_mangkir()
    {
        // Balita 2 tidak di check-in, Balita 3 beda posyandu
        $response = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/antrean/mangkir');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data.balita'); // Hanya Balita 2
    }

    public function test_role_global_tanpa_posyandu_id_melihat_mangkir_permanen()
    {
        // BE4#2: whereIn('posyandu_id', []) membuat mangkir permanen selalu kosong untuk role global.
        $kunjunganMangkir = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita2->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'mangkir',
        ]);

        foreach ([$this->admin, $this->kepala_puskesmas, $this->koordinator_imunisasi, $this->koordinator_gizi] as $roleUser) {
            $balita = collect($this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/antrean/mangkir')->assertStatus(200)->json('data.balita'));
            $this->assertTrue(
                $balita->contains(fn ($b) => ($b['kunjungan_id'] ?? null) === $kunjunganMangkir->id && ($b['is_permanen'] ?? false)),
                "Mangkir permanen tidak tampil untuk {$roleUser->role}"
            );
        }
    }

    public function test_nakes_di_jadwal_yang_belum_disetujui_tidak_mendapat_akses_antrean()
    {
        // Sumber penugasan disamakan dengan middleware/profil: hanya jadwal yang disetujui.
        $jadwalMenunggu = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu2->id,
            'tanggal_sesi' => Carbon::today(),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
            'created_by' => $this->admin->id,
        ]);
        $jadwalMenunggu->petugas()->attach($this->nakes_unassigned->id);

        $this->actingAs($this->nakes_unassigned, 'sanctum')
             ->getJson('/api/v1/antrean/hari-ini?posyandu_id=' . $this->posyandu2->id)
             ->assertStatus(403);
    }

    public function test_kader_dan_bidan_gagal_lihat_mangkir_posyandu_lain()
    {
        $roles = [$this->kader, $this->bidan];
        
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/antrean/mangkir?posyandu_id=' . $this->posyandu2->id);
            $response->assertStatus(403);
        }
    }
}
