<?php

namespace Tests\Feature\Api\MasterData;

use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MasterWilayahControllerTest extends TestCase
{
    use RefreshDatabase;

    public static function semuaRoleProvider()
    {
        return [
            'Role Admin' => ['admin'],
            'Role Kader' => ['kader'],
            'Role Bidan' => ['bidan'],
            'Role Nakes' => ['nakes'],
            'Role Petugas Gizi' => ['petugas_gizi'],
            'Role Kepala Puskesmas' => ['kepala_puskesmas'],
            'Role Koord Imunisasi' => ['koordinator_imunisasi'],
            'Role Koord Gizi' => ['koordinator_gizi'],
        ];
    }

    public static function selainAdminProvider()
    {
        return [
            'Role Kader' => ['kader'],
            'Role Bidan' => ['bidan'],
            'Role Nakes' => ['nakes'],
            'Role Petugas Gizi' => ['petugas_gizi'],
            'Role Kepala Puskesmas' => ['kepala_puskesmas'],
            'Role Koord Imunisasi' => ['koordinator_imunisasi'],
            'Role Koord Gizi' => ['koordinator_gizi'],
        ];
    }

    #[DataProvider('semuaRoleProvider')]
    public function test_semua_role_bisa_mengambil_data_nagari($role)
    {
        Nagari::factory()->count(2)->create();
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/master/nagari');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'nama_nagari']
                ]
            ]);
        $this->assertCount(2, $response->json('data'));
    }

    #[DataProvider('selainAdminProvider')]
    public function test_selain_admin_ditolak_membuat_nagari($role)
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/master/nagari', [
            'nama_nagari' => 'Nagari Ilegal',
        ]);

        $response->assertStatus(403);
    }

    public function test_hanya_admin_bisa_membuat_nagari()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/nagari', [
            'nama_nagari' => 'Nagari Valid',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'nama_nagari' => 'Nagari Valid',
            ]);

        $this->assertDatabaseHas('nagaris', [
            'nama_nagari' => 'Nagari Valid',
        ]);
    }

    #[DataProvider('semuaRoleProvider')]
    public function test_semua_role_bisa_mengambil_data_posyandu($role)
    {
        $nagari = Nagari::factory()->create();
        Posyandu::factory()->count(2)->create(['nagari_id' => $nagari->id]);
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/master/posyandu');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'nama_posyandu', 'nagari_id']
                ]
            ]);
        $this->assertCount(2, $response->json('data'));
    }

    #[DataProvider('selainAdminProvider')]
    public function test_selain_admin_ditolak_membuat_posyandu($role)
    {
        $user = User::factory()->create(['role' => $role]);
        $nagari = Nagari::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/master/posyandu', [
            'nagari_id' => $nagari->id,
            'nama_posyandu' => 'Posyandu Ilegal',
            'alamat_lengkap' => 'Alamat Ilegal',
        ]);

        $response->assertStatus(403);
    }

    public function test_hanya_admin_bisa_membuat_posyandu()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = Nagari::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/posyandu', [
            'nagari_id' => $nagari->id,
            'nama_posyandu' => 'Posyandu Sah',
            'alamat_lengkap' => 'Alamat Sah',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'nama_posyandu' => 'Posyandu Sah',
            ]);
    }

    public function test_hanya_admin_bisa_mengupdate_nagari()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = Nagari::factory()->create(['nama_nagari' => 'Nagari Lama']);

        $response = $this->actingAs($admin, 'sanctum')->putJson('/api/v1/master/nagari/' . $nagari->id, [
            'nama_nagari' => 'Nagari Baru',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'nama_nagari' => 'Nagari Baru',
            ]);

        $this->assertDatabaseHas('nagaris', [
            'id' => $nagari->id,
            'nama_nagari' => 'Nagari Baru',
        ]);
    }

    public function test_hanya_admin_bisa_menghapus_nagari()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = Nagari::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')->deleteJson('/api/v1/master/nagari/' . $nagari->id);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('nagaris', [
            'id' => $nagari->id,
        ]);
    }

    #[DataProvider('semuaRoleProvider')]
    public function test_semua_role_bisa_melihat_detail_posyandu($role)
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/master/posyandu/' . $posyandu->id);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $posyandu->id,
            ]);
    }

    public function test_hanya_admin_bisa_mengupdate_posyandu()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create([
            'nagari_id' => $nagari->id,
            'nama_posyandu' => 'Posyandu Lama',
        ]);

        $response = $this->actingAs($admin, 'sanctum')->putJson('/api/v1/master/posyandu/' . $posyandu->id, [
            'nagari_id' => $nagari->id,
            'nama_posyandu' => 'Posyandu Baru',
            'alamat_lengkap' => 'Alamat Baru',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'nama_posyandu' => 'Posyandu Baru',
            ]);

        $this->assertDatabaseHas('posyandus', [
            'id' => $posyandu->id,
            'nama_posyandu' => 'Posyandu Baru',
        ]);
    }

    public function test_hanya_admin_bisa_menghapus_posyandu()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $response = $this->actingAs($admin, 'sanctum')->deleteJson('/api/v1/master/posyandu/' . $posyandu->id);

        $response->assertStatus(200);

        $this->assertSoftDeleted('posyandus', [
            'id' => $posyandu->id,
        ]);
    }

    public function test_membuat_nagari_gagal_jika_validasi_kosong()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/nagari', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nama_nagari']);
    }

    public function test_membuat_posyandu_gagal_jika_validasi_kosong()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/posyandu', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nama_posyandu', 'nagari_id', 'alamat_lengkap']);
    }

    public function test_membuat_nagari_gagal_jika_nama_duplikat()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Nagari::factory()->create(['nama_nagari' => 'Nagari Duplikat']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/nagari', [
            'nama_nagari' => 'Nagari Duplikat',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nama_nagari']);
    }

    public function test_menghapus_nagari_gagal_jika_masih_memiliki_posyandu()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = Nagari::factory()->create();
        Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $response = $this->actingAs($admin, 'sanctum')->deleteJson('/api/v1/master/nagari/' . $nagari->id);

        $response->assertStatus(400)
                 ->assertJson([
                     'success' => false,
                 ]);
        $this->assertStringContainsString('Posyandu yang terhubung', $response->json('message'));
        $this->assertDatabaseHas('nagaris', ['id' => $nagari->id]);
    }

    public function test_filter_pencarian_posyandu_berdasarkan_nagari_dan_keyword()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagariA = Nagari::factory()->create(['nama_nagari' => 'Nagari Koto']);
        $nagariB = Nagari::factory()->create(['nama_nagari' => 'Nagari Talu']);

        $posyanduA1 = Posyandu::factory()->create(['nagari_id' => $nagariA->id, 'nama_posyandu' => 'Posyandu Mawar']);
        $posyanduA2 = Posyandu::factory()->create(['nagari_id' => $nagariA->id, 'nama_posyandu' => 'Posyandu Melati']);
        $posyanduB1 = Posyandu::factory()->create(['nagari_id' => $nagariB->id, 'nama_posyandu' => 'Posyandu Anggrek']);

        // Filter berdasarkan nagari_id & keyword search
        $response = $this->actingAs($admin, 'sanctum')->getJson("/api/v1/master/posyandu?nagari_id={$nagariA->id}&search=Mawar");

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.id', $posyanduA1->id);
    }

    public function test_membuat_posyandu_gagal_jika_nagari_id_tidak_ada()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/posyandu', [
            'nama_posyandu' => 'Posyandu Fiktif',
            'nagari_id' => 999999,
            'alamat_lengkap' => 'Alamat Jalan Fiktif',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nagari_id']);
    }

    public function test_menghapus_posyandu_gagal_jika_memiliki_sasaran_atau_petugas()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        // Hubungkan balita
        \App\Models\Balita::factory()->create(['posyandu_id' => $posyandu->id]);

        $response = $this->actingAs($admin, 'sanctum')->deleteJson('/api/v1/master/posyandu/' . $posyandu->id);

        $response->assertStatus(422)
                 ->assertJson([
                     'success' => false,
                 ]);
        $this->assertStringContainsString('Masih ada data sasaran', $response->json('message'));
        $this->assertDatabaseHas('posyandus', ['id' => $posyandu->id, 'deleted_at' => null]);
    }
}
