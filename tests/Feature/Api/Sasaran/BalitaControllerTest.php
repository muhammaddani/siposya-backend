<?php

namespace Tests\Feature\Api\Sasaran;

use App\Models\Balita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BalitaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);
        $this->posyanduLain = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);

        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu->id);
        
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->kader->posyandus()->attach($this->posyandu->id);
        
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_can_get_list_balita_with_pagination_and_filter()
    {
        Balita::factory(3)->create(['posyandu_id' => $this->posyandu->id]);
        Balita::factory(2)->create(['posyandu_id' => $this->posyanduLain->id]);

        // Kader sees only 3
        $responseKader = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/balita');
        $responseKader->assertStatus(200)
            ->assertJsonCount(3, 'data.data');

        // Admin sees all 5
        $responseAdmin = $this->actingAs($this->admin, 'sanctum')->getJson('/api/v1/sasaran/balita');
        $responseAdmin->assertStatus(200)
            ->assertJsonCount(5, 'data.data');
    }

    public function test_bidan_can_store_balita()
    {
        $payload = [
            'nik' => '1301021234567800',
            'nomor_kk' => '1301021234567800',
            'nama_anak' => 'Anak Test',
            'anak_ke' => 1,
            'tgl_lahir' => now()->subMonths(10)->format('Y-m-d'),
            'jenis_kelamin' => 'L',
            'usia_hamil' => 38,
            'berat_lahir' => 3.2,
            'panjang_lahir' => 50,
            'lingkar_kepala_lahir' => 34,
            'punya_buku_kia' => true,
            'kia_bayi_kecil' => false,
            'imd' => true,
            'nama_ortu' => 'Ibu Test',
            'nik_ortu' => '1301021234567801',
            'hp_ortu' => '08123456789',
            'alamat_lengkap' => 'Alamat',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyandu->id,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/balita', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.nama_anak', 'Anak Test');

        $this->assertDatabaseHas('balitas', ['nik' => '1301021234567800']);
    }

    private function payloadBalitaAnakDari(string $nikIbu, string $tglLahir, string $nik): array
    {
        return [
            'nik' => $nik,
            'nomor_kk' => '1301021234567800',
            'nama_anak' => 'Anak ' . $nik,
            'anak_ke' => 1,
            'tgl_lahir' => $tglLahir,
            'jenis_kelamin' => 'P',
            'usia_hamil' => 38,
            'berat_lahir' => 3.1,
            'punya_buku_kia' => true,
            'kia_bayi_kecil' => false,
            'imd' => true,
            'nama_ortu' => 'Ibu Test',
            'nik_ortu' => $nikIbu,
            'alamat_lengkap' => 'Alamat',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyandu->id,
        ];
    }

    private function buatIbuDenganKehamilanAktif(string $nik, $hpht): \App\Models\IbuHamil
    {
        $ibu = \App\Models\IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id, 'nik' => $nik]);
        \App\Models\Kehamilan::create([
            'ibu_hamil_id' => $ibu->id,
            'kehamilan_ke' => 2,
            'status' => 'aktif',
            'hpht' => $hpht->format('Y-m-d'),
        ]);

        return $ibu;
    }

    public function test_daftar_kakak_tidak_menutup_kehamilan_ibu_yang_sedang_berjalan()
    {
        $nikIbu = '1301024107950001';
        $ibu = $this->buatIbuDenganKehamilanAktif($nikIbu, now()->subMonths(4));

        // Kakak lahir 3 tahun lalu, jauh sebelum HPHT kehamilan aktif.
        $this->actingAs($this->bidan, 'sanctum')
             ->postJson('/api/v1/sasaran/balita', $this->payloadBalitaAnakDari($nikIbu, now()->subYears(3)->format('Y-m-d'), '1301021234567810'))
             ->assertStatus(201);

        $this->assertDatabaseHas('kehamilans', ['ibu_hamil_id' => $ibu->id, 'status' => 'aktif']);
    }

    public function test_daftar_bayi_baru_lahir_menutup_kehamilan_ibu()
    {
        $nikIbu = '1301024107950002';
        $ibu = $this->buatIbuDenganKehamilanAktif($nikIbu, now()->subMonths(9));
        $tglLahir = now()->subDays(3)->format('Y-m-d');

        $this->actingAs($this->bidan, 'sanctum')
             ->postJson('/api/v1/sasaran/balita', $this->payloadBalitaAnakDari($nikIbu, $tglLahir, '1301021234567811'))
             ->assertStatus(201);

        $kehamilan = \App\Models\Kehamilan::where('ibu_hamil_id', $ibu->id)->firstOrFail();
        $this->assertSame('selesai', $kehamilan->status);
        $this->assertSame($tglLahir, $kehamilan->tanggal_selesai->format('Y-m-d'));
    }

    public function test_can_show_balita_detail()
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $response = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/balita/' . $balita->id);

        $response->assertStatus(200)
                 ->assertJsonPath('data.id', $balita->id);
    }

    public function test_can_update_balita()
    {
        $balita = Balita::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tgl_lahir' => now()->subMonths(10)->format('Y-m-d')
        ]);

        $payload = $balita->toArray();
        $payload['nama_anak'] = 'Nama Baru Update';
        $payload['tgl_lahir'] = now()->subMonths(10)->format('Y-m-d'); // ensure it's not older than 60 months

        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/sasaran/balita/' . $balita->id, $payload);

        $response->assertStatus(200)
                 ->assertJsonPath('data.nama_anak', 'Nama Baru Update');

        $this->assertDatabaseHas('balitas', [
            'id' => $balita->id,
            'nama_anak' => 'Nama Baru Update'
        ]);
    }

    public function test_identitas_balita_masih_bisa_diedit_selama_belum_diluluskan()
    {
        // Genap 60 bulan di tengah bulan ini: masih sasaran (S) dan belum diluluskan,
        // jadi koreksi administrasi bulan ini harus tetap bisa disimpan.
        $tglLahir = now()->startOfMonth()->subMonths(60)->addDay()->format('Y-m-d');
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => $tglLahir]);

        $payload = $balita->toArray();
        $payload['nama_anak'] = 'Koreksi Nama';
        $payload['tgl_lahir'] = $tglLahir;

        $this->actingAs($this->bidan, 'sanctum')
             ->putJson('/api/v1/sasaran/balita/' . $balita->id, $payload)
             ->assertStatus(200);
    }

    public function test_identitas_balita_tidak_bisa_diubah_ke_usia_di_luar_sasaran()
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => now()->subMonths(10)->format('Y-m-d')]);

        $payload = $balita->toArray();
        $payload['tgl_lahir'] = now()->startOfMonth()->subMonths(60)->format('Y-m-d');

        $this->actingAs($this->bidan, 'sanctum')
             ->putJson('/api/v1/sasaran/balita/' . $balita->id, $payload)
             ->assertStatus(422)
             ->assertJsonValidationErrors(['tgl_lahir']);
    }

    public function test_bidan_can_destroy_balita()
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id]);

        // Alasan penghapusan wajib.
        $this->actingAs($this->bidan, 'sanctum')->deleteJson('/api/v1/sasaran/balita/' . $balita->id)
            ->assertStatus(422)->assertJsonValidationErrors(['alasan_hapus']);
        $this->assertNotSoftDeleted('balitas', ['id' => $balita->id]);

        $response = $this->actingAs($this->bidan, 'sanctum')->deleteJson('/api/v1/sasaran/balita/' . $balita->id, ['alasan_hapus' => 'lainnya']);

        $response->assertStatus(200);
        $this->assertSoftDeleted('balitas', ['id' => $balita->id]);
    }

    public function test_kader_cannot_destroy_balita()
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $response = $this->actingAs($this->kader, 'sanctum')->deleteJson('/api/v1/sasaran/balita/' . $balita->id);

        $response->assertStatus(403);
    }

    public function test_can_restore_and_mutasi_balita()
    {
        // Must delete first so we can restore.
        // Create in a posyandu the bidan DOES NOT have access to,
        // so that the current BalitaController (with withoutGlobalScopes) can find it.
        $balita = Balita::factory()->create([
            'posyandu_id' => $this->posyanduLain->id,
            'nik' => '1301021234567800',
        ]);
        $balita->delete();

        $payload = [
            'nik' => '1301021234567800',
            'posyandu_id' => $this->posyandu->id, // Bidan wants to register to her posyandu
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/balita/restore-mutasi', $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('balitas', [
            'id' => $balita->id,
            'posyandu_id' => $this->posyandu->id,
            'deleted_at' => null,
        ]);
    }

    public function test_can_view_riwayat_balita()
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $response = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/balita/' . $balita->id . '/riwayat');

        $response->assertStatus(200)
                 ->assertJsonStructure(['data' => ['kunjungans']]);
    }

    public function test_store_balita_gagal_jika_validasi_kosong()
    {
        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/balita', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nik', 'nama_anak', 'tgl_lahir', 'berat_lahir']);
    }

    public function test_berat_lahir_wajib_saat_daftar_dan_edit()
    {
        // Berat lahir syarat impor Format Identitas e-PPGBM, jadi tidak boleh kosong.
        $payload = $this->payloadBalitaAnakDari('1301021234567899', now()->subMonths(5)->format('Y-m-d'), '1301021234567830');
        unset($payload['berat_lahir']);
        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/balita', $payload)
             ->assertStatus(422)->assertJsonValidationErrors(['berat_lahir']);

        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => now()->subMonths(10)->format('Y-m-d')]);
        $edit = $balita->toArray();
        $edit['berat_lahir'] = null;
        $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/sasaran/balita/' . $balita->id, $edit)
             ->assertStatus(422)->assertJsonValidationErrors(['berat_lahir']);
    }

    public function test_kader_can_store_balita()
    {
        $payload = [
            'nik' => '1301021234567800',
            'nomor_kk' => '1301021234567800',
            'nama_anak' => 'Anak Kader',
            'anak_ke' => 1,
            'tgl_lahir' => now()->subMonths(10)->format('Y-m-d'),
            'jenis_kelamin' => 'L',
            'usia_hamil' => 38,
            'berat_lahir' => 3.2,
            'panjang_lahir' => 50,
            'lingkar_kepala_lahir' => 34,
            'punya_buku_kia' => true,
            'kia_bayi_kecil' => false,
            'imd' => true,
            'nama_ortu' => 'Ibu Test',
            'nik_ortu' => '1301021234567801',
            'hp_ortu' => '08123456789',
            'alamat_lengkap' => 'Alamat',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyandu->id,
        ];

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/sasaran/balita', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.nama_anak', 'Anak Kader');
    }

    public function test_store_balita_gagal_jika_nik_sudah_dipakai()
    {
        Balita::factory()->create(['nik' => '1301021234567899']);

        $payload = [
            'nik' => '1301021234567899', // duplicate NIK
            'nomor_kk' => '1301021234567800',
            'nama_anak' => 'Anak Duplicate',
            'tgl_lahir' => now()->subMonths(10)->format('Y-m-d'),
            'jenis_kelamin' => 'L',
            'nama_ortu' => 'Ibu Test',
            'alamat_lengkap' => 'Alamat',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyandu->id,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/balita', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nik']);
    }

    public function test_restore_mutasi_balita_gagal_jika_nik_tidak_ditemukan()
    {
        $payload = [
            'nik' => '9999999999999999',
            'posyandu_id' => $this->posyandu->id,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/balita/restore-mutasi', $payload);

        $response->assertStatus(404);
    }

    public function test_bidan_cannot_store_balita_di_posyandu_lain()
    {
        $payload = [
            'nik' => '1301021234567899',
            'nomor_kk' => '1301021234567800',
            'nama_anak' => 'Anak Test',
            'anak_ke' => 1,
            'tgl_lahir' => now()->subMonths(10)->format('Y-m-d'),
            'jenis_kelamin' => 'L',
            'usia_hamil' => 38,
            'berat_lahir' => 3.2,
            'panjang_lahir' => 50,
            'lingkar_kepala_lahir' => 34,
            'punya_buku_kia' => true,
            'kia_bayi_kecil' => false,
            'imd' => true,
            'nama_ortu' => 'Ibu Test',
            'nik_ortu' => '1301021234567801',
            'hp_ortu' => '08123456789',
            'alamat_lengkap' => 'Alamat',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyanduLain->id, // Bidan tidak punya akses ke sini
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/balita', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['posyandu_id']);
    }

    public function test_role_selain_bidan_dan_kader_ditolak_mendaftarkan_balita()
    {
        $payload = [
            'nik' => '1301021234567800',
            'nomor_kk' => '1301021234567800',
            'nama_anak' => 'Anak Test',
            'tgl_lahir' => now()->subMonths(10)->format('Y-m-d'),
            'jenis_kelamin' => 'L',
            'nama_ortu' => 'Ibu Test',
            'alamat_lengkap' => 'Alamat',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyandu->id,
        ];

        $unauthorizedRoles = ['admin', 'kepala_puskesmas', 'koordinator_imunisasi', 'koordinator_gizi', 'nakes', 'petugas_gizi'];

        foreach ($unauthorizedRoles as $role) {
            $user = User::factory()->create(['role' => $role]);
            $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/sasaran/balita', $payload);
            $response->assertStatus(403);
        }
    }

    public function test_admin_ditolak_menghapus_balita()
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $response = $this->actingAs($this->admin, 'sanctum')->deleteJson('/api/v1/sasaran/balita/' . $balita->id);

        $response->assertStatus(403);
    }

    public function test_restore_mutasi_menolak_balita_yang_sudah_lulus_usia()
    {
        $balita = Balita::factory()->create([
            'posyandu_id' => $this->posyanduLain->id,
            'nik' => '1301021234567820',
            'tgl_lahir' => now()->subMonths(61)->format('Y-m-d'),
        ]);
        $balita->delete();

        $this->actingAs($this->bidan, 'sanctum')
             ->postJson('/api/v1/sasaran/balita/restore-mutasi', ['nik' => '1301021234567820', 'posyandu_id' => $this->posyandu->id])
             ->assertStatus(422);

        $this->assertSoftDeleted('balitas', ['id' => $balita->id]);
    }

    public function test_restore_mutasi_menyesuaikan_nagari_dengan_posyandu_tujuan()
    {
        $nagariLama = Nagari::factory()->create();
        $posyanduLama = Posyandu::factory()->create(['nagari_id' => $nagariLama->id]);
        $balita = Balita::factory()->create(['posyandu_id' => $posyanduLama->id, 'nagari_id' => $nagariLama->id, 'nik' => '1301021234567821']);
        $balita->delete();

        $this->actingAs($this->bidan, 'sanctum')
             ->postJson('/api/v1/sasaran/balita/restore-mutasi', ['nik' => '1301021234567821', 'posyandu_id' => $this->posyandu->id])
             ->assertStatus(200);

        $this->assertDatabaseHas('balitas', ['id' => $balita->id, 'posyandu_id' => $this->posyandu->id, 'nagari_id' => $this->nagari->id, 'deleted_at' => null]);
    }
}
