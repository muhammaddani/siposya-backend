<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_login_berhasil_dengan_kredensial_valid()
    {
        $user = User::factory()->create([
            'username' => 'bidandesa',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'username' => 'bidandesa',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => [
                        'id', 'username', 'role'
                    ],
                    'access_token',
                    'token_type'
                ]
            ]);
    }

    public function test_login_gagal_dengan_kredensial_salah()
    {
        $user = User::factory()->create([
            'username' => 'bidandesa',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'username' => 'bidandesa',
            'password' => 'salahpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Username atau password salah.',
            ]);
    }

    public function test_dapat_mengambil_profil_user_yang_sedang_login()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/auth/me');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'username' => $user->username,
                ]
            ]);
    }

    public function test_dapat_memperbarui_profil()
    {
        $user = User::factory()->create([
            'nama_lengkap' => 'Nama Lama',
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/v1/auth/profile', [
            'username' => 'namabaru',
            'nama_lengkap' => 'Nama Baru Update',
            'jenis_kelamin' => 'P',
            'no_hp' => '081234567890',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'nama_lengkap' => 'Nama Baru Update',
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'nama_lengkap' => 'Nama Baru Update',
        ]);
    }

    public function test_dapat_mengubah_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('passwordlama'),
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/v1/auth/password', [
            'current_password' => 'passwordlama',
            'new_password' => 'passwordbaru123',
            'new_password_confirmation' => 'passwordbaru123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Password berhasil diubah.',
            ]);

        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }

    public function test_logout_berhasil()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/v1/auth/logout');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Logout berhasil.',
            ]);

        $this->assertCount(0, $user->tokens);
    }

    public function test_logout_all_berhasil()
    {
        $user = User::factory()->create();
        $token1 = $user->createToken('test-token-1')->plainTextToken;
        $user->createToken('test-token-2');

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token1,
        ])->postJson('/api/v1/auth/logout-all');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Berhasil keluar dari semua perangkat.',
            ]);

        $this->assertCount(0, $user->tokens);
    }

    public function test_login_gagal_karena_validasi_input_kosong()
    {
        $response = $this->postJson('/api/v1/auth/login', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['username', 'password']);
    }

    public function test_update_profil_gagal_karena_validasi_kosong()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/v1/auth/profile', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nama_lengkap', 'username']);
    }

    public function test_ubah_password_gagal_jika_password_lama_salah()
    {
        $user = User::factory()->create([
            'password' => Hash::make('passwordlama'),
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/v1/auth/password', [
            'current_password' => 'salahpassword',
            'new_password' => 'passwordbaru123',
            'new_password_confirmation' => 'passwordbaru123',
        ]);

        $response->assertStatus(422)
                 ->assertJson(['success' => false, 'message' => 'Password lama salah.']);
    }

    public function test_ubah_password_gagal_jika_konfirmasi_berbeda()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/v1/auth/password', [
            'current_password' => 'password',
            'new_password' => 'passwordbaru123',
            'new_password_confirmation' => 'beda123',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['new_password']);
    }

    public function test_profil_me_mengembalikan_relasi_posyandu_untuk_bidan_dan_kosong_untuk_admin()
    {
        $nagari = \App\Models\Nagari::factory()->create();
        $posyandu = \App\Models\Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $bidan = User::factory()->create(['role' => 'bidan']);
        $bidan->posyandus()->attach($posyandu->id);

        $admin = User::factory()->create(['role' => 'admin']);

        // Bidan punya posyandus
        $responseBidan = $this->actingAs($bidan, 'sanctum')->getJson('/api/v1/auth/me');
        $responseBidan->assertStatus(200)
                      ->assertJsonCount(1, 'data.posyandus')
                      ->assertJsonPath('data.posyandus.0.id', $posyandu->id);

        // Admin posyandus kosong
        $responseAdmin = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/auth/me');
        $responseAdmin->assertStatus(200)
                      ->assertJsonCount(0, 'data.posyandus');
    }

    public function test_akses_tanpa_token_dan_token_invalid_ditolak_401()
    {
        $responseNoToken = $this->getJson('/api/v1/auth/me');
        $responseNoToken->assertStatus(401);

        $responseInvalidToken = $this->withHeaders([
            'Authorization' => 'Bearer invalid_dummy_token_123',
        ])->getJson('/api/v1/auth/me');
        $responseInvalidToken->assertStatus(401);
    }

    public function test_update_profil_gagal_jika_username_sudah_digunakan()
    {
        User::factory()->create(['username' => 'userlain']);
        $user = User::factory()->create(['username' => 'usersaya']);

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/v1/auth/profile', [
            'nama_lengkap' => 'Nama Saya',
            'username' => 'userlain',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['username']);
    }

    public function test_update_profil_jenis_kelamin_kosong_ditolak_422_bukan_500()
    {
        // BE2#3: '' menjadi null (ConvertEmptyStringsToNull), lolos 'nullable', lalu kolom enum
        // NOT NULL gagal dengan QueryException (500).
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')->putJson('/api/v1/auth/profile', [
            'nama_lengkap' => 'Nama Saya',
            'username' => $user->username,
            'jenis_kelamin' => '',
        ])->assertStatus(422)->assertJsonValidationErrors(['jenis_kelamin']);
    }

    public function test_parameter_bulan_tahun_tidak_valid_dari_nakes_tidak_500()
    {
        // BE1#2: middleware meneruskan `tahun` mentah ke whereYear; `abc` menjadi 500 di PostgreSQL.
        $nakes = User::factory()->create(['role' => 'nakes']);
        foreach (['tahun=abc', 'bulan=abc', 'bulan=13', 'tahun=2026&bulan=2'] as $query) {
            $this->actingAs($nakes, 'sanctum')->getJson('/api/v1/auth/me?' . $query)->assertStatus(200);
        }
    }

    public function test_update_profil_gagal_jika_jenis_kelamin_tidak_valid()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/v1/auth/profile', [
            'nama_lengkap' => 'Nama Saya',
            'username' => $user->username,
            'jenis_kelamin' => 'X',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['jenis_kelamin']);
    }

    public function test_ubah_password_gagal_jika_password_baru_kurang_dari_6_karakter()
    {
        $user = User::factory()->create([
            'password' => Hash::make('passwordlama'),
        ]);

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/v1/auth/password', [
            'current_password' => 'passwordlama',
            'new_password' => '12345',
            'new_password_confirmation' => '12345',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['new_password']);
    }

    public function test_ubah_password_otomatis_mencabut_token_di_perangkat_lain_token_kebal_fix()
    {
        $user = User::factory()->create([
            'password' => Hash::make('passwordlama'),
        ]);

        // Simulasikan 2 sesi token: Device A dan Device B
        $tokenA = $user->createToken('device-a')->plainTextToken;
        $tokenB = $user->createToken('device-b')->plainTextToken;

        // Ubah password via Device A
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $tokenA,
        ])->putJson('/api/v1/auth/password', [
            'current_password' => 'passwordlama',
            'new_password' => 'passwordbaru123',
            'new_password_confirmation' => 'passwordbaru123',
        ]);

        $response->assertStatus(200);

        $this->assertCount(1, $user->fresh()->tokens);

        app('auth')->forgetGuards();

        // Token A tetap valid untuk request me
        $responseMeA = $this->withHeaders([
            'Authorization' => 'Bearer ' . $tokenA,
        ])->getJson('/api/v1/auth/me');
        $responseMeA->assertStatus(200);

        app('auth')->forgetGuards();

        // Token B di perangkat lain otomatis hangus (401)
        $responseMeB = $this->withHeaders([
            'Authorization' => 'Bearer ' . $tokenB,
        ])->getJson('/api/v1/auth/me');
        $responseMeB->assertStatus(401);
    }

    public function test_logout_mendukung_pencatatan_alasan_idle_timeout()
    {
        $user = User::factory()->create();
        $token = $user->createToken('idle-test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/v1/auth/logout', [
            'reason' => 'idle_timeout',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'auth',
            'description' => 'logout_idle',
            'causer_id' => $user->id,
        ]);
    }

    public function test_login_dikunci_setelah_5_percobaan_gagal_untuk_username_yang_sama()
    {
        User::factory()->create(['username' => 'target', 'password' => Hash::make('password123')]);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/login', ['username' => 'target', 'password' => 'salah'])->assertStatus(401);
        }

        // Percobaan ke-6, walau password benar, ditolak sampai jeda habis.
        $this->postJson('/api/v1/auth/login', ['username' => 'target', 'password' => 'password123'])
             ->assertStatus(429)
             ->assertJsonPath('success', false);
    }

    public function test_login_berhasil_berulang_tidak_terkunci()
    {
        // Hanya percobaan GAGAL yang dihitung, sehingga login sah berulang (mis. e2e) tidak terkunci.
        User::factory()->create(['username' => 'sering', 'password' => Hash::make('password123')]);

        for ($i = 0; $i < 8; $i++) {
            $this->postJson('/api/v1/auth/login', ['username' => 'sering', 'password' => 'password123'])->assertStatus(200);
        }
    }

    public function test_login_berhasil_mereset_hitungan_gagal()
    {
        User::factory()->create(['username' => 'lupa', 'password' => Hash::make('password123')]);

        foreach ([4, 4] as $jumlahGagal) {
            for ($i = 0; $i < $jumlahGagal; $i++) {
                $this->postJson('/api/v1/auth/login', ['username' => 'lupa', 'password' => 'salah'])->assertStatus(401);
            }
            $this->postJson('/api/v1/auth/login', ['username' => 'lupa', 'password' => 'password123'])->assertStatus(200);
        }
    }

    /**
     * Nakes & petugas gizi tidak terikat ke posyandu (pivot), hanya ke jadwal. Profil yang dikirim
     * ke FE harus memuat posyandu dari jadwal bulan ini (sama dengan dasar hak aksesnya), beserta
     * tanggal sesinya, agar FE bisa memilih posyandu aktif.
     */
    private function nakesDenganDuaPenugasanBulanIni(): array
    {
        $nagari = \App\Models\Nagari::factory()->create();
        $posA = \App\Models\Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $posB = \App\Models\Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $posLain = \App\Models\Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $nakes = User::factory()->create(['role' => 'nakes', 'username' => 'nakes_dua', 'password' => Hash::make('password123')]);

        $awal = now()->startOfMonth();
        foreach ([[$posA, 4, 'disetujui'], [$posB, 19, 'disetujui'], [$posLain, 9, 'menunggu']] as [$pos, $hari, $acc]) {
            $jadwal = \App\Models\JadwalPosyandu::create([
                'posyandu_id' => $pos->id,
                'tanggal_sesi' => $awal->copy()->addDays($hari)->toDateString(),
                'status_acc' => $acc,
                'status' => 'terjadwal',
            ]);
            $jadwal->petugas()->attach($nakes->id);
        }

        return [$nakes, $posA, $posB, $awal];
    }

    public function test_profil_nakes_memuat_posyandu_dari_jadwal_bulan_ini_beserta_tanggal_sesi()
    {
        [$nakes, $posA, $posB, $awal] = $this->nakesDenganDuaPenugasanBulanIni();

        $posyandus = collect($this->actingAs($nakes, 'sanctum')->getJson('/api/v1/auth/me')
            ->assertStatus(200)->json('data.posyandus'))->keyBy('id');

        // Jadwal yang belum disetujui tidak dihitung.
        $this->assertEqualsCanonicalizing([$posA->id, $posB->id], $posyandus->keys()->all());
        $this->assertSame([$awal->copy()->addDays(4)->toDateString()], $posyandus[$posA->id]['tanggal_sesi_penugasan']);
        $this->assertSame([$awal->copy()->addDays(19)->toDateString()], $posyandus[$posB->id]['tanggal_sesi_penugasan']);
        $this->assertArrayHasKey('nagari', $posyandus[$posA->id]);
    }

    public function test_login_nakes_memuat_posyandu_dari_jadwal_bulan_ini()
    {
        [, $posA, $posB] = $this->nakesDenganDuaPenugasanBulanIni();

        $ids = collect($this->postJson('/api/v1/auth/login', ['username' => 'nakes_dua', 'password' => 'password123'])
            ->assertStatus(200)->json('data.user.posyandus'))->pluck('id')->all();

        $this->assertEqualsCanonicalizing([$posA->id, $posB->id], $ids);
    }

    public function test_profil_petugas_gizi_memuat_posyandu_dari_jadwal_mpasi()
    {
        $posyandu = \App\Models\Posyandu::factory()->create();
        $gizi = User::factory()->create(['role' => 'petugas_gizi']);
        $jadwal = \App\Models\JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => now()->startOfMonth()->addDays(9)->toDateString(),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
        ]);
        $mpasi = \App\Models\JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $jadwal->id, 'status_acc' => 'disetujui']);
        $mpasi->petugas()->attach($gizi->id);

        $ids = collect($this->actingAs($gizi, 'sanctum')->getJson('/api/v1/auth/me')->json('data.posyandus'))->pluck('id')->all();

        $this->assertSame([$posyandu->id], $ids);
    }

    public function test_profil_nakes_tanpa_penugasan_kosong_dan_bidan_tetap_dari_pivot()
    {
        $nakes = User::factory()->create(['role' => 'nakes']);
        $this->actingAs($nakes, 'sanctum')->getJson('/api/v1/auth/me')->assertJsonCount(0, 'data.posyandus');

        $posyandu = \App\Models\Posyandu::factory()->create();
        $bidan = User::factory()->create(['role' => 'bidan']);
        $bidan->posyandus()->attach($posyandu->id);
        $this->actingAs($bidan, 'sanctum')->getJson('/api/v1/auth/me')
             ->assertJsonCount(1, 'data.posyandus')
             ->assertJsonPath('data.posyandus.0.id', $posyandu->id);
    }
}
