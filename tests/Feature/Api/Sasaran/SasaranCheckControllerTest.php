<?php

namespace Tests\Feature\Api\Sasaran;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\User;
use App\Models\Nagari;
use App\Models\Posyandu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SasaranCheckControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->posyandu = $posyandu;

        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($posyandu->id);
        
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->kader->posyandus()->attach($posyandu->id);
    }

    public function test_bidan_can_check_nik_not_exists()
    {
        $response = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/sasaran/check-nik/1301021234567890');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data' => [
                         'is_exists' => false
                     ]
                 ]);
    }

    public function test_cek_nik_di_posyandu_sendiri_menampilkan_nama_lengkap()
    {
        $balita = Balita::factory()->create(['nik' => '1301021234567891', 'posyandu_id' => $this->posyandu->id]);

        $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/check-nik/1301021234567891')
             ->assertStatus(200)
             ->assertJson(['success' => true, 'data' => [
                 'is_exists' => true,
                 'tipe_sasaran' => 'balita',
                 'status' => 'aktif',
                 'nama' => $balita->nama_anak,
                 'posyandu_id' => $this->posyandu->id,
             ]]);
    }

    public function test_cek_nik_posyandu_lain_menyamarkan_nama_dan_posyandu()
    {
        // Factory membuat posyandu baru (bukan posyandu kader).
        Balita::factory()->create(['nik' => '1301021234567892', 'nama_anak' => 'Siti Aminah']);

        $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/check-nik/1301021234567892')
             ->assertStatus(200)
             ->assertJsonPath('data.is_exists', true)
             ->assertJsonPath('data.status', 'aktif')
             ->assertJsonPath('data.nama', 'S*** A***')
             ->assertJsonPath('data.posyandu_id', null);
    }

    public function test_can_check_soft_deleted_ibu_hamil()
    {
        $bumil = IbuHamil::factory()->create(['nik' => '1301021234567893', 'nama_ibu' => 'Rina']);
        $bumil->delete();

        $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/sasaran/check-nik/1301021234567893')
             ->assertStatus(200)
             ->assertJsonPath('data.tipe_sasaran', 'ibu_hamil')
             ->assertJsonPath('data.status', 'soft_deleted')
             ->assertJsonPath('data.nama', 'R***');
    }

    public function test_cek_nik_dibatasi_30_permintaan_per_menit()
    {
        for ($i = 0; $i < 30; $i++) {
            $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/check-nik/1301021234567890')->assertStatus(200);
        }
        $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/check-nik/1301021234567890')->assertStatus(429);
    }

    public function test_invalid_nik_format_returns_400()
    {
        $response = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/sasaran/check-nik/123');

        $response->assertStatus(400)
                 ->assertJson([
                     'success' => false,
                     'message' => 'NIK tidak valid, harus 16 digit angka.'
                 ]);
    }

    #[DataProvider('unauthorizedRolesProvider')]
    public function test_unauthorized_roles_cannot_check_nik($role)
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/sasaran/check-nik/1301021234567890');
        
        $response->assertStatus(403);
    }

    public static function unauthorizedRolesProvider()
    {
        return [
            ['admin'],
            ['nakes'],
            ['petugas_gizi'],
            ['kepala_puskesmas'],
            ['koordinator_imunisasi'],
            ['koordinator_gizi'],
        ];
    }
}
