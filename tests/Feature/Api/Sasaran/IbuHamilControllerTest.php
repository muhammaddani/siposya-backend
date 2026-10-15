<?php

namespace Tests\Feature\Api\Sasaran;

use App\Models\IbuHamil;
use App\Models\Kehamilan;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IbuHamilControllerTest extends TestCase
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

    public function test_can_get_list_ibu_hamil_with_pagination_and_filter()
    {
        IbuHamil::factory(3)->create(['posyandu_id' => $this->posyandu->id]);
        IbuHamil::factory(2)->create(['posyandu_id' => $this->posyanduLain->id]);

        // Kader sees only 3
        $responseKader = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/bumil');
        $responseKader->assertStatus(200)
            ->assertJsonCount(3, 'data.data');

        // Admin sees all 5
        $responseAdmin = $this->actingAs($this->admin, 'sanctum')->getJson('/api/v1/sasaran/bumil');
        $responseAdmin->assertStatus(200)
            ->assertJsonCount(5, 'data.data');
    }

    public function test_bidan_can_store_ibu_hamil()
    {
        $payload = [
            'nik' => '1301021234567800',
            'no_kk' => '1301021234567800',
            'nama_ibu' => 'Ibu Test',
            'tanggal_lahir' => now()->subYears(25)->format('Y-m-d'),
            'tinggi_badan' => 160.5,
            'nik_suami' => '1301021234567801',
            'nama_suami' => 'Suami Test',
            'no_telp' => '08123456789',
            'alamat_lengkap' => 'Alamat Bumil',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyandu->id,
            
            // Tambahan untuk store kehamilan (dari StoreIbuHamilRequest)
            'kehamilan_ke' => 1,
            'berat_badan_sebelum_hamil' => 55,
            'lila_baseline' => 24,
            'hpht_pendaftaran' => now()->subMonths(2)->format('Y-m-d'),
            'kepemilikan_buku_kia' => true,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/bumil', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.nama_ibu', 'Ibu Test');

        $this->assertDatabaseHas('ibu_hamils', ['nik' => '1301021234567800']);
        $this->assertDatabaseHas('kehamilans', ['kehamilan_ke' => 1, 'status' => 'aktif']);
    }

    public function test_kader_can_store_ibu_hamil()
    {
        $payload = [
            'nik' => '1301021234567811',
            'no_kk' => '1301021234567800',
            'nama_ibu' => 'Ibu Kader',
            'tanggal_lahir' => now()->subYears(25)->format('Y-m-d'),
            'tinggi_badan' => 160.5,
            'nik_suami' => '1301021234567801',
            'nama_suami' => 'Suami Test',
            'no_telp' => '08123456789',
            'alamat_lengkap' => 'Alamat Bumil',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyandu->id,
            
            // Tambahan untuk store kehamilan (dari StoreIbuHamilRequest)
            'kehamilan_ke' => 1,
            'berat_badan_sebelum_hamil' => 55,
            'lila_baseline' => 24,
            'hpht_pendaftaran' => now()->subMonths(2)->format('Y-m-d'),
            'kepemilikan_buku_kia' => true,
        ];

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/sasaran/bumil', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.nama_ibu', 'Ibu Kader');
    }

    public function test_can_show_ibu_hamil_detail()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $response = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/bumil/' . $bumil->id);

        $response->assertStatus(200)
                 ->assertJsonPath('data.id', $bumil->id);
    }

    public function test_show_ibu_hamil_mengirim_tanggal_lahir_sebagai_y_m_d()
    {
        // Cast 'date' tanpa format diserialisasi ke ISO UTC (H-1 17:00Z di WIB) dan membuat
        // form edit FE menyimpan tanggal mundur satu hari.
        $bumil = IbuHamil::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_lahir' => '1998-03-15',
        ]);

        $this->actingAs($this->kader, 'sanctum')
             ->getJson('/api/v1/sasaran/bumil/' . $bumil->id)
             ->assertStatus(200)
             ->assertJsonPath('data.tanggal_lahir', '1998-03-15');
    }

    public function test_can_update_ibu_hamil()
    {
        $bumil = IbuHamil::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_lahir' => now()->subYears(25)->format('Y-m-d')
        ]);

        $payload = [
            'nik' => $bumil->nik,
            'no_kk' => $bumil->no_kk,
            'nama_ibu' => 'Nama Baru Update',
            'tanggal_lahir' => $bumil->tanggal_lahir->format('Y-m-d'),
            'tinggi_badan' => $bumil->tinggi_badan,
            'alamat_lengkap' => $bumil->alamat_lengkap ?? 'Alamat Update',
            'nagari_id' => $bumil->nagari_id,
            'posyandu_id' => $bumil->posyandu_id,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/sasaran/bumil/' . $bumil->id, $payload);

        $response->assertStatus(200)
                 ->assertJsonPath('data.nama_ibu', 'Nama Baru Update');

        $this->assertDatabaseHas('ibu_hamils', [
            'id' => $bumil->id,
            'nama_ibu' => 'Nama Baru Update'
        ]);
    }

    public function test_ibu_overdue_tetap_bisa_diedit_dan_hpht_dibatasi_12_bulan()
    {
        // BE3#9: HPHT > 11 bulan (kehamilan masih aktif, daftar overdue) sebelumnya selalu 422.
        $hpht = now()->subMonths(11)->subDays(15)->format('Y-m-d');
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id, 'tanggal_lahir' => now()->subYears(25)->format('Y-m-d')]);
        \App\Models\Kehamilan::create(['ibu_hamil_id' => $bumil->id, 'kehamilan_ke' => 1, 'status' => 'aktif', 'hpht' => $hpht, 'kepemilikan_buku_kia' => 1]);

        $payload = fn (array $ubah) => array_merge([
            'nik' => $bumil->nik, 'no_kk' => $bumil->no_kk, 'nama_ibu' => 'Ibu Overdue',
            'tanggal_lahir' => $bumil->tanggal_lahir->format('Y-m-d'), 'alamat_lengkap' => 'Alamat',
            'nagari_id' => $bumil->nagari_id, 'posyandu_id' => $bumil->posyandu_id,
            'kehamilan_ke' => 1, 'berat_badan_sebelum_hamil' => null, 'lila_baseline' => null,
            'hpht_pendaftaran' => $hpht, 'kepemilikan_buku_kia' => 1,
        ], $ubah);

        // HPHT tidak diubah: diterima walau > 11 bulan.
        $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/sasaran/bumil/' . $bumil->id, $payload([]))->assertStatus(200);
        // HPHT diubah ke lebih dari 12 bulan lalu: ditolak.
        $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/sasaran/bumil/' . $bumil->id, $payload(['hpht_pendaftaran' => now()->subMonths(13)->format('Y-m-d')]))
             ->assertStatus(422)->assertJsonValidationErrors(['hpht_pendaftaran']);
        // HPHT dikoreksi ke 11,5 bulan lalu (masih <= 12 bulan): diterima.
        $koreksi = now()->subMonths(11)->subDays(20)->format('Y-m-d');
        $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/sasaran/bumil/' . $bumil->id, $payload(['hpht_pendaftaran' => $koreksi]))->assertStatus(200);
    }

    public function test_simpan_dan_edit_bumil_tanpa_key_opsional_tidak_500()
    {
        // BE3#4: key opsional yang tidak dikirim sebelumnya membuat "Undefined array key" (500).
        $r = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/bumil', [
            'nik' => '1371010101950777', 'nama_ibu' => 'Ibu Tanpa BB', 'tanggal_lahir' => '1995-01-01',
            'alamat_lengkap' => 'Alamat', 'nagari_id' => $this->posyandu->nagari_id, 'posyandu_id' => $this->posyandu->id,
            'kehamilan_ke' => 1, 'hpht_pendaftaran' => now()->subMonths(2)->format('Y-m-d'), 'kepemilikan_buku_kia' => 1,
        ]);
        $r->assertStatus(201);
        $ibu = IbuHamil::where('nik', '1371010101950777')->firstOrFail();
        $this->assertNull($ibu->kehamilanAktif->berat_badan_sebelum_hamil);

        // Edit identitas saja: data kehamilan aktif tidak berubah.
        $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/sasaran/bumil/' . $ibu->id, [
            'nik' => $ibu->nik, 'nama_ibu' => 'Nama Diubah', 'tanggal_lahir' => '1995-01-01',
            'alamat_lengkap' => 'Alamat', 'nagari_id' => $ibu->nagari_id, 'posyandu_id' => $ibu->posyandu_id,
        ])->assertStatus(200);
        $kehamilan = $ibu->fresh()->kehamilanAktif;
        $this->assertSame(1, (int) $kehamilan->kehamilan_ke);
        $this->assertSame(now()->subMonths(2)->format('Y-m-d'), $kehamilan->hpht->format('Y-m-d'));
        $this->assertSame('Nama Diubah', $ibu->fresh()->nama_ibu);
    }

    public function test_database_menolak_kehamilan_aktif_kedua_untuk_ibu_yang_sama()
    {
        // BE3#14: pengecekan aplikasi bersifat check-then-insert; index unik parsial adalah pengaman
        // terakhir bila dua "Hamil Baru" datang bersamaan.
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
        \App\Models\Kehamilan::create(['ibu_hamil_id' => $bumil->id, 'kehamilan_ke' => 1, 'status' => 'aktif', 'hpht' => now()->subMonths(2)->toDateString(), 'kepemilikan_buku_kia' => 1]);

        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        \App\Models\Kehamilan::create(['ibu_hamil_id' => $bumil->id, 'kehamilan_ke' => 2, 'status' => 'aktif', 'hpht' => now()->subMonth()->toDateString(), 'kepemilikan_buku_kia' => 1]);
    }

    public function test_kehamilan_selesai_tidak_dihitung_oleh_index_kehamilan_aktif()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
        \App\Models\Kehamilan::create(['ibu_hamil_id' => $bumil->id, 'kehamilan_ke' => 1, 'status' => 'selesai', 'hpht' => now()->subYears(2)->toDateString(), 'tanggal_selesai' => now()->subYear()->toDateString(), 'kepemilikan_buku_kia' => 1]);
        \App\Models\Kehamilan::create(['ibu_hamil_id' => $bumil->id, 'kehamilan_ke' => 2, 'status' => 'aktif', 'hpht' => now()->subMonth()->toDateString(), 'kepemilikan_buku_kia' => 1]);

        $this->assertSame(2, $bumil->kehamilans()->count());
    }

    public function test_bidan_can_destroy_ibu_hamil()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);

        // Alasan penghapusan wajib.
        $this->actingAs($this->bidan, 'sanctum')->deleteJson('/api/v1/sasaran/bumil/' . $bumil->id)
            ->assertStatus(422)->assertJsonValidationErrors(['alasan_hapus']);
        $this->assertNotSoftDeleted('ibu_hamils', ['id' => $bumil->id]);

        $response = $this->actingAs($this->bidan, 'sanctum')->deleteJson('/api/v1/sasaran/bumil/' . $bumil->id, ['alasan_hapus' => 'lainnya']);

        $response->assertStatus(200);
        $this->assertSoftDeleted('ibu_hamils', ['id' => $bumil->id]);
    }

    public function test_kader_cannot_destroy_ibu_hamil()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $response = $this->actingAs($this->kader, 'sanctum')->deleteJson('/api/v1/sasaran/bumil/' . $bumil->id);

        $response->assertStatus(403);
    }

    public function test_can_restore_and_mutasi_ibu_hamil()
    {
        // Create in a posyandu the bidan DOES NOT have access to,
        // so that the current Controller (with withoutGlobalScopes) can find it.
        $bumil = IbuHamil::factory()->create([
            'posyandu_id' => $this->posyanduLain->id,
            'nik' => '1301021234567800',
        ]);
        $bumil->delete();

        $payload = [
            'nik' => '1301021234567800',
            'posyandu_id' => $this->posyandu->id, // Bidan wants to register to her posyandu
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/bumil/restore-mutasi', $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('ibu_hamils', [
            'id' => $bumil->id,
            'posyandu_id' => $this->posyandu->id,
            'deleted_at' => null,
        ]);
    }

    public function test_can_view_riwayat_ibu_hamil()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $response = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/bumil/' . $bumil->id . '/riwayat');

        $response->assertStatus(200)
                 ->assertJsonStructure(['data' => ['kehamilans']]);
    }

    public function test_bidan_can_tambah_kehamilan()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $payload = [
            'kehamilan_ke' => 1,
            'berat_badan_sebelum_hamil' => 55.5,
            'lila_baseline' => 24,
            'hpht_pendaftaran' => now()->subMonths(1)->format('Y-m-d'),
            'kepemilikan_buku_kia' => true,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/bumil/' . $bumil->id . '/kehamilan', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.kehamilan_ke', 1);
                 
        $this->assertDatabaseHas('kehamilans', [
            'ibu_hamil_id' => $bumil->id,
            'kehamilan_ke' => 1
        ]);
    }

    public function test_tambah_kehamilan_menyimpan_tb_ke_identitas_ibu()
    {
        // FE2#3/M8: TB dari form Hamil Baru sebelumnya dibuang diam-diam.
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id, 'tinggi_badan' => 150]);

        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/bumil/' . $bumil->id . '/kehamilan', [
            'kehamilan_ke' => 1,
            'tinggi_badan' => 152.5,
            'hpht_pendaftaran' => now()->subMonths(1)->format('Y-m-d'),
            'kepemilikan_buku_kia' => 1,
        ])->assertStatus(201);

        $this->assertEquals(152.5, (float) $bumil->fresh()->tinggi_badan);
    }

    public function test_bidan_can_tutup_kehamilan()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
        
        // Simulasikan kehamilan_aktif
        \DB::table('kehamilans')->insert([
            'ibu_hamil_id' => $bumil->id,
            'kehamilan_ke' => 1,
            'status' => 'aktif',
            'hpht' => now()->subMonths(9)->format('Y-m-d'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $payload = [
            'status' => 'selesai',
            'tanggal_selesai' => now()->format('Y-m-d'),
            'persalinan_ke' => 1,
            'tempat_persalinan' => 'puskesmas',
            'catatan' => 'Lahir normal tanpa komplikasi',
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/sasaran/bumil/' . $bumil->id . '/tutup-kehamilan', $payload);

        $response->assertStatus(200)
                 ->assertJsonPath('data.kehamilan_aktif', null);
                 
        $this->assertDatabaseHas('kehamilans', [
            'ibu_hamil_id' => $bumil->id,
            'status' => 'selesai'
        ]);
    }

    public function test_tutup_kehamilan_keguguran_dengan_payload_form_fe()
    {
        // FE mengirim seluruh defaultValues form: persalinan_ke & tempat_persalinan ikut terkirim
        // sebagai '' (menjadi null oleh ConvertEmptyStringsToNull) walau status keguguran.
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
        \DB::table('kehamilans')->insert([
            'ibu_hamil_id' => $bumil->id,
            'kehamilan_ke' => 1,
            'status' => 'aktif',
            'hpht' => now()->subMonths(3)->format('Y-m-d'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $payload = [
            'status' => 'keguguran',
            'tanggal_selesai' => now()->format('Y-m-d'),
            'persalinan_ke' => '',
            'tempat_persalinan' => '',
            'catatan' => '',
        ];

        $this->actingAs($this->bidan, 'sanctum')
             ->putJson('/api/v1/sasaran/bumil/' . $bumil->id . '/tutup-kehamilan', $payload)
             ->assertStatus(200);

        $this->assertDatabaseHas('kehamilans', [
            'ibu_hamil_id' => $bumil->id,
            'status' => 'keguguran',
            'persalinan_ke' => null,
            'tempat_persalinan' => null,
        ]);
    }

    public function test_tutup_kehamilan_ditolak_jika_tanggal_selesai_sebelum_hpht()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
        $hpht = now()->subMonths(2);
        \DB::table('kehamilans')->insert([
            'ibu_hamil_id' => $bumil->id,
            'kehamilan_ke' => 1,
            'status' => 'aktif',
            'hpht' => $hpht->format('Y-m-d'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $payload = [
            'status' => 'keguguran',
            'tanggal_selesai' => $hpht->copy()->subDay()->format('Y-m-d'),
        ];

        $this->actingAs($this->bidan, 'sanctum')
             ->putJson('/api/v1/sasaran/bumil/' . $bumil->id . '/tutup-kehamilan', $payload)
             ->assertStatus(422);

        $this->assertDatabaseHas('kehamilans', ['ibu_hamil_id' => $bumil->id, 'status' => 'aktif']);
    }

    public function test_bidan_can_get_overdue_bumil()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
        
        // Simulasikan kehamilan overdue (10 bulan)
        \DB::table('kehamilans')->insert([
            'ibu_hamil_id' => $bumil->id,
            'kehamilan_ke' => 1,
            'status' => 'aktif',
            'hpht' => now()->subMonths(10)->format('Y-m-d'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/sasaran/bumil/overdue');

        $response->assertStatus(200)
                 ->assertJsonPath('data.0.id', $bumil->id);
    }

    public function test_peringatan_konfirmasi_persalinan_mulai_hpht_plus_294_hari()
    {
        $buat = function (int $hariSejakHpht) {
            $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
            \DB::table('kehamilans')->insert([
                'ibu_hamil_id' => $bumil->id,
                'kehamilan_ke' => 1,
                'status' => 'aktif',
                'hpht' => now()->subDays($hariSejakHpht)->format('Y-m-d'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $bumil->id;
        };

        $belum = $buat(293);   // 41 minggu 6 hari
        $pas = $buat(294);     // tepat 42 minggu
        $lewat12Bulan = $buat(400); // sudah wilayah penutupan otomatis

        $ids = collect($this->actingAs($this->bidan, 'sanctum')
            ->getJson('/api/v1/sasaran/bumil/overdue')
            ->assertStatus(200)
            ->json('data'))->pluck('id');

        $this->assertNotContains($belum, $ids);
        $this->assertContains($pas, $ids);
        $this->assertNotContains($lewat12Bulan, $ids);
    }

    public function test_role_selain_bidan_ditolak_akses_daftar_bumil_overdue()
    {
        $response = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/sasaran/bumil/overdue');
        $response->assertStatus(403);
        
        $responseAdmin = $this->actingAs($this->admin, 'sanctum')->getJson('/api/v1/sasaran/bumil/overdue');
        $responseAdmin->assertStatus(403);
    }

    public function test_store_ibu_hamil_gagal_jika_validasi_kosong()
    {
        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/bumil', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nik', 'nama_ibu', 'tanggal_lahir']);
    }

    public function test_tambah_kehamilan_gagal_jika_validasi_kosong()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/bumil/' . $bumil->id . '/kehamilan', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['kehamilan_ke', 'hpht_pendaftaran']);
    }

    public function test_tambah_kehamilan_gagal_jika_masih_ada_kehamilan_aktif()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
        
        \DB::table('kehamilans')->insert([
            'ibu_hamil_id' => $bumil->id,
            'kehamilan_ke' => 1,
            'status' => 'aktif',
            'hpht' => now()->subMonths(2)->format('Y-m-d'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $payload = [
            'kehamilan_ke' => 2,
            'hpht_pendaftaran' => now()->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/bumil/' . $bumil->id . '/kehamilan', $payload);

        $response->assertStatus(422);
    }

    public function test_tutup_kehamilan_gagal_jika_tidak_ada_kehamilan_aktif()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $payload = [
            'status' => 'selesai',
            'tanggal_selesai' => now()->format('Y-m-d'),
            'persalinan_ke' => 1,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/sasaran/bumil/' . $bumil->id . '/tutup-kehamilan', $payload);

        $response->assertStatus(422);
    }

    public function test_bidan_cannot_store_ibu_hamil_di_posyandu_lain()
    {
        $payload = [
            'nik' => '1301021234567899',
            'no_kk' => '1301021234567800',
            'nama_ibu' => 'Ibu Test',
            'tanggal_lahir' => now()->subYears(25)->format('Y-m-d'),
            'tinggi_badan' => 160.5,
            'nik_suami' => '1301021234567801',
            'nama_suami' => 'Suami Test',
            'no_telp' => '08123456789',
            'alamat_lengkap' => 'Alamat Bumil',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyanduLain->id, // Bidan tidak punya akses ke sini
            
            // Tambahan untuk store kehamilan (dari StoreIbuHamilRequest)
            'kehamilan_ke' => 1,
            'berat_badan_sebelum_hamil' => 55,
            'lila_baseline' => 24,
            'hpht_pendaftaran' => now()->subMonths(2)->format('Y-m-d'),
            'kepemilikan_buku_kia' => true,
        ];

        $response = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/sasaran/bumil', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['posyandu_id']);
    }

    public function test_role_selain_bidan_dan_kader_ditolak_mendaftarkan_ibu_hamil()
    {
        $payload = [
            'nik' => '1301021234567800',
            'no_kk' => '1301021234567800',
            'nama_ibu' => 'Ibu Test',
            'tanggal_lahir' => now()->subYears(25)->format('Y-m-d'),
            'alamat_lengkap' => 'Alamat Bumil',
            'nagari_id' => $this->nagari->id,
            'posyandu_id' => $this->posyandu->id,
            'kehamilan_ke' => 1,
            'hpht_pendaftaran' => now()->subMonths(2)->format('Y-m-d'),
        ];

        $unauthorizedRoles = ['admin', 'kepala_puskesmas', 'koordinator_imunisasi', 'koordinator_gizi', 'nakes', 'petugas_gizi'];

        foreach ($unauthorizedRoles as $role) {
            $user = User::factory()->create(['role' => $role]);
            $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/sasaran/bumil', $payload);
            $response->assertStatus(403);
        }
    }

    public function test_admin_ditolak_menghapus_ibu_hamil()
    {
        $bumil = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);

        $response = $this->actingAs($this->admin, 'sanctum')->deleteJson('/api/v1/sasaran/bumil/' . $bumil->id);

        $response->assertStatus(403);
    }
}
