<?php

namespace Tests\Unit\Services;

use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use RefreshDatabase;

    protected UserService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new UserService();
    }

    public function test_get_paginated_users_dengan_filter_dan_limit_all()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $bidan = User::factory()->create([
            'username' => 'bidan_target',
            'nama_lengkap' => 'Bidan Sari',
            'role' => 'bidan',
        ]);
        $bidan->posyandus()->attach($posyandu->id);

        User::factory()->create([
            'username' => 'kader_lain',
            'nama_lengkap' => 'Kader Tati',
            'role' => 'kader',
        ]);

        // Filter role & search
        $result = $this->service->getPaginatedUsers('Sari', 'bidan', $posyandu->id);
        $this->assertEquals(1, $result->total());
        $this->assertEquals($bidan->id, $result->items()[0]->id);

        // Limit all
        $all = $this->service->getPaginatedUsers(null, null, null, 'all');
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $all);
        $this->assertCount(2, $all);
    }

    public function test_store_user_dengan_penugasan_posyandu_dan_activity_log()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $nagari = Nagari::factory()->create();
        $posyandu1 = Posyandu::factory()->create(['nagari_id' => $nagari->id, 'nama_posyandu' => 'Posyandu Melati']);
        $posyandu2 = Posyandu::factory()->create(['nagari_id' => $nagari->id, 'nama_posyandu' => 'Posyandu Mawar']);

        $data = [
            'username' => 'bidan_desa_baru',
            'password' => 'secret123',
            'nama_lengkap' => 'Bidan Baru',
            'role' => 'bidan',
            'jenis_kelamin' => 'P',
        ];

        $newUser = $this->service->storeUser($data, [$posyandu1->id, $posyandu2->id]);

        $this->assertCount(2, $newUser->posyandus);
        $this->assertDatabaseHas('activity_log', [
            'subject_id' => $newUser->id,
            'description' => 'created',
            'causer_id' => $admin->id,
        ]);
    }

    public function test_update_user_promosi_ke_role_global_otomatis_mengosongkan_posyandu()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $user = User::factory()->create(['role' => 'kader']);
        $user->posyandus()->attach($posyandu->id);
        $this->assertCount(1, $user->fresh()->posyandus);

        // Promosi menjadi koordinator imunisasi (role global)
        $this->service->updateUser($user, [
            'role' => 'koordinator_imunisasi',
            'nama_lengkap' => 'Kader Naik Pangkat',
        ], [], false);

        $this->assertCount(0, $user->fresh()->posyandus);
        $this->assertEquals('koordinator_imunisasi', $user->fresh()->role);
    }

    public function test_delete_user_gagal_jika_menghapus_akun_sendiri_self_deletion_prevention()
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(422);
        $this->expectExceptionMessage('Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');

        $this->service->deleteUser($user, $user->id);
    }

    public function test_delete_user_berhasil_soft_delete_user_lain()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $targetUser = User::factory()->create(['role' => 'kader']);

        $this->service->deleteUser($targetUser, $admin->id);

        $this->assertSoftDeleted('users', [
            'id' => $targetUser->id,
        ]);
    }
}
