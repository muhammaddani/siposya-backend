<?php

namespace Tests\Feature\Api;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->nakes = User::factory()->create(['role' => 'nakes']);
        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu->id);
        $this->petugas_gizi = User::factory()->create(['role' => 'petugas_gizi']);
        $this->kepala_puskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);
        $this->koordinator_imunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $this->koordinator_gizi = User::factory()->create(['role' => 'koordinator_gizi']);
        
        Balita::factory(3)->create(['posyandu_id' => $this->posyandu->id]);
        IbuHamil::factory(2)->create(['posyandu_id' => $this->posyandu->id]);
    }

    // --- DAFTAR ROLE YANG DIIZINKAN --- //
    public function test_bidan_bisa_akses_statistik_sasaran_default()
    {
        $response = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran');
        $response->assertStatus(200)->assertJsonPath('success', true);
    }

    public function test_kepala_puskesmas_bisa_akses_statistik_sasaran()
    {
        $response = $this->actingAs($this->kepala_puskesmas, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran');
        $response->assertStatus(200)->assertJsonPath('success', true);
    }
    
    public function test_koordinator_imunisasi_bisa_akses_statistik_sasaran()
    {
        $response = $this->actingAs($this->koordinator_imunisasi, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran');
        $response->assertStatus(200)->assertJsonPath('success', true);
    }
    
    public function test_koordinator_gizi_bisa_akses_statistik_sasaran()
    {
        $response = $this->actingAs($this->koordinator_gizi, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran');
        $response->assertStatus(200)->assertJsonPath('success', true);
    }
    
    public function test_semua_role_diizinkan_bisa_akses_kinerja_posyandu()
    {
        $roles = [$this->bidan, $this->kepala_puskesmas, $this->koordinator_imunisasi, $this->koordinator_gizi];
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/dashboard/kinerja-posyandu');
            $response->assertStatus(200)->assertJsonPath('success', true);
        }
    }

    // --- DAFTAR ROLE YANG DITOLAK --- //
    public function test_kader_gagal_akses_statistik_sasaran_karena_role()
    {
        $response = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran');
        $response->assertStatus(403);
    }
    
    public function test_nakes_gagal_akses_statistik_sasaran_karena_role()
    {
        $response = $this->actingAs($this->nakes, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran');
        $response->assertStatus(403);
    }
    
    public function test_admin_gagal_akses_statistik_sasaran_karena_role()
    {
        $response = $this->actingAs($this->admin, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran');
        $response->assertStatus(403);
    }
    
    public function test_petugas_gizi_gagal_akses_statistik_sasaran_karena_role()
    {
        $response = $this->actingAs($this->petugas_gizi, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran');
        $response->assertStatus(403);
    }

    public function test_semua_role_ditolak_gagal_akses_kinerja_posyandu()
    {
        $roles = [$this->admin, $this->kader, $this->nakes, $this->petugas_gizi];
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/dashboard/kinerja-posyandu');
            $response->assertStatus(403);
        }
    }

    // --- FILTER & VALIDASI --- //
    public function test_bidan_bisa_akses_statistik_sasaran_dengan_filter_valid()
    {
        $response = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran?bulan=5&tahun=2024');
        $response->assertStatus(200)->assertJsonPath('success', true);
    }

    public function test_gagal_akses_statistik_dengan_filter_bulan_tidak_valid()
    {
        $response = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran?bulan=13');
        $response->assertStatus(422);
    }
    
    public function test_gagal_akses_statistik_dengan_filter_tahun_tidak_valid()
    {
        $response = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/dashboard/statistik-sasaran?tahun=1999');
        $response->assertStatus(422);
    }
    
    public function test_gagal_kinerja_posyandu_karena_parameter_salah()
    {
        $response = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/dashboard/kinerja-posyandu?bulan=-1');
        $response->assertStatus(422);
    }
}
