<?php

namespace Tests\Feature\Api\MasterData;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public static function roleMelihatUserProvider()
    {
        return [
            'Role Admin' => ['admin'],
            'Role Koordinator Imunisasi' => ['koordinator_imunisasi'],
            'Role Koordinator Gizi' => ['koordinator_gizi'],
        ];
    }

    public static function roleDitolakMelihatUserProvider()
    {
        return [
            'Role Kader' => ['kader'],
            'Role Bidan' => ['bidan'],
            'Role Nakes' => ['nakes'],
            'Role Petugas Gizi' => ['petugas_gizi'],
            'Role Kepala Puskesmas' => ['kepala_puskesmas'],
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

    #[DataProvider('roleMelihatUserProvider')]
    public function test_role_berwenang_bisa_melihat_daftar_user($role)
    {
        $user = User::factory()->create(['role' => $role]);
        User::factory()->count(3)->create(['role' => 'kader']);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/master/user');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'data' => [
                        '*' => ['id', 'nama_lengkap', 'role']
                    ]
                ]
            ]);
    }

    public function test_daftar_user_untuk_koordinator_hanya_kolom_publik()
    {
        // BE2#9: koordinator memilih petugas jadwal (cukup id & nama); data pribadi tidak dikirim.
        User::factory()->create(['role' => 'nakes', 'nip' => '1987', 'no_hp' => '0812', 'alamat_lengkap' => 'Rumah']);
        $koordinator = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $admin = User::factory()->create(['role' => 'admin']);

        $untukKoordinator = $this->actingAs($koordinator, 'sanctum')->getJson('/api/v1/master/user?role=nakes&limit=all')->assertOk()->json('data.0');
        $this->assertEqualsCanonicalizing(['id', 'nama_lengkap', 'role'], array_keys($untukKoordinator));

        $untukAdmin = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/master/user?role=nakes&limit=all')->assertOk()->json('data.0');
        $this->assertSame('0812', $untukAdmin['no_hp']);
        $this->assertArrayHasKey('posyandus', $untukAdmin);
    }

    #[DataProvider('roleDitolakMelihatUserProvider')]
    public function test_role_tidak_berwenang_ditolak_melihat_daftar_user($role)
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/master/user');

        $response->assertStatus(403);
    }

    #[DataProvider('selainAdminProvider')]
    public function test_selain_admin_ditolak_membuat_user($role)
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/master/user', [
            'username' => 'kader_baru',
            'password' => 'password123',
            'role' => 'kader',
            'nama_lengkap' => 'Kader Baru',
            'jenis_kelamin' => 'P',
        ]);

        $response->assertStatus(403);
    }

    public function test_hanya_admin_bisa_membuat_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/user', [
            'username' => 'nakes_baru',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'nakes',
            'nama_lengkap' => 'Nakes Baru',
            'jenis_kelamin' => 'L',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'username' => 'nakes_baru',
                'role' => 'nakes',
            ]);
    }

    public function test_admin_bisa_menghapus_user_soft_delete()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $userToDelete = User::factory()->create(['username' => 'kader_delete']);

        $response = $this->actingAs($admin, 'sanctum')->deleteJson('/api/v1/master/user/' . $userToDelete->id);

        $response->assertStatus(200);

        $this->assertSoftDeleted('users', [
            'id' => $userToDelete->id,
        ]);
    }

    public function test_hanya_admin_bisa_melihat_detail_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/master/user/' . $user->id);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $user->id,
            ]);
    }

    public function test_hanya_admin_bisa_mengupdate_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'nama_lengkap' => 'Nama Lama',
        ]);

        $posyandu = \App\Models\Posyandu::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')->putJson('/api/v1/master/user/' . $user->id, [
            'username' => 'usernamebaru',
            'nama_lengkap' => 'Nama Baru',
            'role' => 'bidan',
            'jenis_kelamin' => 'P',
            'no_hp' => '081234567890',
            'posyandu_ids' => [$posyandu->id],
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'nama_lengkap' => 'Nama Baru',
                'role' => 'bidan',
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'nama_lengkap' => 'Nama Baru',
            'role' => 'bidan',
        ]);
    }

    public function test_membuat_user_gagal_jika_validasi_kosong()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/user', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['username', 'nama_lengkap', 'role', 'jenis_kelamin', 'password']);
    }

    public function test_membuat_user_bidan_gagal_jika_posyandu_ids_kosong()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/user', [
            'username' => 'bidan123',
            'password' => 'password123',
            'nama_lengkap' => 'Bidan Desa',
            'role' => 'bidan',
            'jenis_kelamin' => 'P',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['posyandu_ids']);
    }

    public function test_membuat_user_gagal_jika_username_sudah_dipakai()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $existing = User::factory()->create(['username' => 'kader123']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/user', [
            'username' => 'kader123',
            'password' => 'password123',
            'nama_lengkap' => 'Kader Baru',
            'role' => 'kader',
            'jenis_kelamin' => 'P',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['username']);
    }

    public function test_filter_pencarian_user_berdasarkan_keyword_dan_role()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['username' => 'bidan_desa_siti', 'nama_lengkap' => 'Siti Aminah', 'role' => 'bidan']);
        User::factory()->create(['username' => 'kader_desa_ani', 'nama_lengkap' => 'Ani Nur', 'role' => 'kader']);

        // Filter role kader dan search Ani
        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/master/user?role=kader&search=Ani');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data.data')
                 ->assertJsonPath('data.data.0.username', 'kader_desa_ani');
    }

    public function test_selain_admin_ditolak_melihat_detail_user()
    {
        $bidan = User::factory()->create(['role' => 'bidan']);
        $targetUser = User::factory()->create(['role' => 'kader']);

        $response = $this->actingAs($bidan, 'sanctum')->getJson('/api/v1/master/user/' . $targetUser->id);

        $response->assertStatus(403);
    }

    public function test_admin_bisa_membuat_user_bidan_dengan_banyak_posyandu()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = \App\Models\Nagari::factory()->create();
        $posyandu1 = \App\Models\Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $posyandu2 = \App\Models\Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/user', [
            'username' => 'bidan_multi',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'bidan',
            'nama_lengkap' => 'Bidan Multi Posyandu',
            'jenis_kelamin' => 'P',
            'posyandu_ids' => [$posyandu1->id, $posyandu2->id],
        ]);

        $response->assertStatus(201)
                 ->assertJsonCount(2, 'data.posyandus');

        $createdUser = User::where('username', 'bidan_multi')->first();
        $this->assertCount(2, $createdUser->posyandus);
    }

    public function test_pendaftaran_kader_gagal_jika_ditugaskan_lebih_dari_satu_posyandu()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = \App\Models\Nagari::factory()->create();
        $posyandu1 = \App\Models\Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $posyandu2 = \App\Models\Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/user', [
            'username' => 'kader_greedy',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'kader',
            'nama_lengkap' => 'Kader Banyak Posyandu',
            'jenis_kelamin' => 'P',
            'posyandu_ids' => [$posyandu1->id, $posyandu2->id],
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['posyandu_ids']);
    }

    public function test_mengubah_role_lokal_ke_global_otomatis_mengosongkan_posyandu()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nagari = \App\Models\Nagari::factory()->create();
        $posyandu = \App\Models\Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $user = User::factory()->create(['role' => 'kader']);
        $user->posyandus()->attach($posyandu->id);
        $this->assertCount(1, $user->fresh()->posyandus);

        // Promosikan kader menjadi nakes (global)
        $response = $this->actingAs($admin, 'sanctum')->putJson('/api/v1/master/user/' . $user->id, [
            'username' => $user->username,
            'nama_lengkap' => $user->nama_lengkap,
            'role' => 'nakes',
            'jenis_kelamin' => 'P',
        ]);

        $response->assertStatus(200);
        $this->assertCount(0, $user->fresh()->posyandus);
    }

    public function test_admin_ditolak_menghapus_akunnya_sendiri_yang_sedang_aktif()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->deleteJson('/api/v1/master/user/' . $admin->id);

        $response->assertStatus(422)
                 ->assertJson([
                     'success' => false,
                 ]);
        $this->assertStringContainsString('tidak dapat menghapus akun Anda sendiri', $response->json('message'));
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'deleted_at' => null]);
    }

    private function payloadUpdate(User $user, array $extra = []): array
    {
        return array_merge([
            'username' => $user->username,
            'nama_lengkap' => $user->nama_lengkap,
            'role' => $user->role,
            'jenis_kelamin' => $user->jenis_kelamin,
        ], $extra);
    }

    public function test_reset_password_oleh_admin_mencabut_semua_token_dan_tercatat()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create(['role' => 'koordinator_gizi']);
        $target->createToken('hp');
        $target->createToken('laptop');

        $this->actingAs($admin, 'sanctum')
             ->putJson('/api/v1/master/user/' . $target->id, $this->payloadUpdate($target, ['password' => 'passwordbaru1']))
             ->assertStatus(200);

        $this->assertSame(0, $target->tokens()->count());
        $log = \Spatie\Activitylog\Models\Activity::where('description', 'password_reset_by_admin')->first();
        $this->assertNotNull($log);
        $this->assertSame($target->id, (int) $log->subject_id);
        $this->assertStringNotContainsString('passwordbaru1', json_encode($log->properties));
    }

    public function test_update_tanpa_password_tidak_mencabut_token()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create(['role' => 'koordinator_gizi']);
        $target->createToken('hp');

        $this->actingAs($admin, 'sanctum')
             ->putJson('/api/v1/master/user/' . $target->id, $this->payloadUpdate($target, ['nama_lengkap' => 'Nama Baru']))
             ->assertStatus(200);

        $this->assertSame(1, $target->tokens()->count());
    }

    public function test_admin_tidak_bisa_mengubah_role_akunnya_sendiri()
    {
        // Mencegah sistem kehilangan admin terakhir.
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'sanctum')
             ->putJson('/api/v1/master/user/' . $admin->id, $this->payloadUpdate($admin, ['role' => 'kepala_puskesmas']))
             ->assertStatus(422);

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin']);
    }
}
