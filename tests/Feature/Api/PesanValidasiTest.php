<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pesan validasi bawaan Laravel tampil dalam bahasa Indonesia (lang/id). */
class PesanValidasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_pesan_validasi_bawaan_berbahasa_indonesia()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/master/user', ['role' => 'bukan_peran', 'nip' => str_repeat('9', 300)]);

        $response->assertStatus(422);
        $this->assertSame('Kolom username wajib diisi.', $response->json('errors.username.0'));
        $this->assertSame('Peran yang dipilih tidak valid.', $response->json('errors.role.0'));
        $this->assertStringContainsString('kesalahan lainnya', $response->json('message'));
        $this->assertStringNotContainsString('field', $response->json('message'));
    }

    public function test_nama_kolom_singkatan_ditampilkan_rapi()
    {
        $this->assertSame('Kolom NIK wajib diisi.', __('validation.required', ['attribute' => __('validation.attributes.nik')]));
        $this->assertSame('id', app()->getLocale());
    }
}
