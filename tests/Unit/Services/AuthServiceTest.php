<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Services\AuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AuthService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AuthService();
    }

    public function test_login_berhasil_mengembalikan_token_dan_mencatat_activity()
    {
        $user = User::factory()->create([
            'username' => 'petugas_aktif',
            'password' => Hash::make('password123'),
        ]);

        $result = $this->service->login([
            'username' => 'petugas_aktif',
            'password' => 'password123',
        ], '127.0.0.1', 'PHPUnitAgent');

        $this->assertArrayHasKey('access_token', $result);
        $this->assertEquals('Bearer', $result['token_type']);
        $this->assertEquals($user->id, $result['user']->id);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'auth',
            'description' => 'login_success',
            'causer_id' => $user->id,
        ]);
    }

    public function test_login_gagal_password_salah_melempar_exception_401()
    {
        User::factory()->create([
            'username' => 'petugas_aktif',
            'password' => Hash::make('password123'),
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(401);
        $this->expectExceptionMessage('Username atau password salah.');

        $this->service->login([
            'username' => 'petugas_aktif',
            'password' => 'salahpassword',
        ], '127.0.0.1', 'PHPUnitAgent');
    }

    public function test_login_gagal_input_kosong_melempar_validation_exception()
    {
        $this->expectException(ValidationException::class);

        $this->service->login([], '127.0.0.1', 'PHPUnitAgent');
    }

    public function test_update_profile_berhasil_dan_mencatat_activity()
    {
        $user = User::factory()->create([
            'nama_lengkap' => 'Nama Sebelum Update',
            'username' => 'username_lama',
        ]);

        $updatedUser = $this->service->updateProfile($user, [
            'nama_lengkap' => 'Nama Sesudah Update',
            'username' => 'username_baru',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567890',
        ], '127.0.0.1', 'PHPUnitAgent');

        $this->assertEquals('Nama Sesudah Update', $updatedUser->nama_lengkap);
        $this->assertEquals('username_baru', $updatedUser->username);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'auth',
            'description' => 'profile_updated',
            'causer_id' => $user->id,
        ]);
    }

    public function test_update_profile_gagal_jika_username_sudah_digunakan()
    {
        User::factory()->create(['username' => 'user_terpakai']);
        $user = User::factory()->create(['username' => 'user_saya']);

        $this->expectException(ValidationException::class);

        $this->service->updateProfile($user, [
            'nama_lengkap' => 'Nama Saya',
            'username' => 'user_terpakai',
        ], '127.0.0.1', 'PHPUnitAgent');
    }

    public function test_change_password_berhasil_dan_mencabut_token_sesi_lain_token_kebal_fix()
    {
        $user = User::factory()->create([
            'password' => Hash::make('passwordlama'),
        ]);

        // Simulasikan 3 token: 1 token saat ini, 2 token di perangkat lain
        $token1 = $user->createToken('device-current');
        $user->createToken('device-other-1');
        $user->createToken('device-other-2');

        $this->assertCount(3, $user->tokens);

        // Set token saat ini pada instance user
        $user->withAccessToken($token1->accessToken);

        $this->service->changePassword($user, [
            'current_password' => 'passwordlama',
            'new_password' => 'passwordbaru123',
            'new_password_confirmation' => 'passwordbaru123',
        ], '127.0.0.1', 'PHPUnitAgent');

        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));

        // Token perangkat lain terhapus, hanya token saat ini yang tersisa
        $this->assertCount(1, $user->fresh()->tokens);
        $this->assertEquals($token1->accessToken->id, $user->fresh()->tokens->first()->id);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'auth',
            'description' => 'password_changed',
            'causer_id' => $user->id,
        ]);
    }

    public function test_change_password_gagal_jika_password_lama_salah()
    {
        $user = User::factory()->create([
            'password' => Hash::make('passwordlama'),
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(422);
        $this->expectExceptionMessage('Password lama salah.');

        $this->service->changePassword($user, [
            'current_password' => 'passwordsalah',
            'new_password' => 'passwordbaru123',
            'new_password_confirmation' => 'passwordbaru123',
        ], '127.0.0.1', 'PHPUnitAgent');
    }

    public function test_logout_menghapus_token_dan_mencatat_alasan()
    {
        $user = User::factory()->create();
        $tokenInstance = $user->createToken('test-token');

        $this->service->logout($user, $tokenInstance->accessToken, '127.0.0.1', 'PHPUnitAgent', 'idle_timeout');

        $this->assertCount(0, $user->fresh()->tokens);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'auth',
            'description' => 'logout_idle',
            'causer_id' => $user->id,
        ]);
    }

    public function test_logout_all_menghapus_seluruh_token_user()
    {
        $user = User::factory()->create();
        $user->createToken('token-1');
        $user->createToken('token-2');

        $this->assertCount(2, $user->tokens);

        $this->service->logoutAll($user, '127.0.0.1', 'PHPUnitAgent');

        $this->assertCount(0, $user->fresh()->tokens);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'auth',
            'description' => 'logout_all',
            'causer_id' => $user->id,
        ]);
    }
}
