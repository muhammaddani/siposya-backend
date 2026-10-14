<?php

namespace Tests\Feature\Api\Pelayanan;

use App\Models\IbuHamil;
use App\Models\Kehamilan;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganNifas;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KunjunganNifasControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);
        $this->posyanduLain = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);

        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->kader->posyandus()->attach($this->posyandu->id);

        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu->id);
        
        $this->nakes = User::factory()->create(['role' => 'nakes']);

        // Roles that should be denied from operational actions
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->petugas_gizi = User::factory()->create(['role' => 'petugas_gizi']);
        $this->kepala_puskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);
        $this->koordinator_imunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $this->koordinator_gizi = User::factory()->create(['role' => 'koordinator_gizi']);

        // Group of roles for easy iteration
        $this->allOtherRoles = [
            $this->admin, $this->petugas_gizi, $this->kepala_puskesmas,
            $this->koordinator_imunisasi, $this->koordinator_gizi
        ];

        // Jadwal hari ini
        $this->jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => Carbon::today(),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
            'created_by' => $this->admin->id,
        ]);
        
        $this->bumil = IbuHamil::factory()->create([
            'posyandu_id' => $this->posyandu->id,
        ]);
        
        $this->kehamilan = Kehamilan::create([
            'ibu_hamil_id' => $this->bumil->id,
            'hpht' => Carbon::now()->subMonths(10)->format('Y-m-d'),
            'htp' => Carbon::now()->subMonths(1)->format('Y-m-d'),
            'tanggal_selesai' => Carbon::now()->subDays(10)->format('Y-m-d'),
            'status' => 'selesai',
            'kehamilan_ke' => 1
        ]);
    }
    
    // ==========================================
    // 1. RBAC (Perizinan 8 Role) SESI LIVE
    // ==========================================
    
    public function test_selain_kader_ditolak_melakukan_checkin()
    {
        $roles = array_merge([$this->bidan, $this->nakes], $this->allOtherRoles);

        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->postJson('/api/v1/kunjungan/nifas/check-in', [
                'id' => $this->bumil->id
            ]);
            $response->assertStatus(403);
        }
    }

    public function test_selain_kader_ditolak_melakukan_langkah_2_3_5_saat_sesi_live()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);
        
        $roles = array_merge([$this->bidan, $this->nakes], $this->allOtherRoles);
        
        $payloadUkur = ['berat_badan' => 60.5, 'lila' => 26.5];
        $payloadEdukasi = ['edukasi' => 'ASI Eksklusif', 'menyusui' => true];

        foreach ($roles as $roleUser) {
            // Ukur (Meja 2)
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/ukur', $payloadUkur);
            $response->assertStatus(403);
            
            // Catat (Meja 3)
            $kunjungan->update(['status_pelayanan' => 'antri_meja_3']);
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/catat');
            $response->assertStatus(403);
            
            // Edukasi (Meja 5)
            $kunjungan->update(['status_pelayanan' => 'antri_meja_5']);
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/edukasi', $payloadEdukasi);
            $response->assertStatus(403);
        }
    }

    public function test_selain_nakes_dan_bidan_ditolak_melakukan_langkah_4_saat_sesi_live()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_4',
            'jenis_kunjungan' => 'posyandu',
        ]);
        
        $roles = array_merge([$this->kader], $this->allOtherRoles);
        $payloadTindakan = ['tekanan_darah' => '120/80', 'pemberian_vit_a' => true];

        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/tindakan', $payloadTindakan);
            $response->assertStatus(403);
        }
    }

    // ==========================================
    // 2. LOGIKA SWEEPING (KUNJUNGAN RUMAH)
    // ==========================================
    
    public function test_role_operasional_bisa_akses_langkah_4_saat_sweeping()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_4',
            'jenis_kunjungan' => 'kunjungan_rumah', 
        ]);

        $payloadTindakan = ['tekanan_darah' => '120/80', 'pemberian_vit_a' => true];
        
        // Kader yang tadinya dilarang, saat sweeping jadi dibolehkan
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/tindakan', $payloadTindakan);
        $response->assertStatus(200);
    }
    
    public function test_role_non_operasional_ditolak_akses_seluruh_tindakan_sweeping()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'kunjungan_rumah', 
        ]);
        
        $payloadUkur = ['berat_badan' => 60.5, 'lila' => 26.5];
        
        foreach ($this->allOtherRoles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/ukur', $payloadUkur);
            $response->assertStatus(403);
        }
    }

    public function test_gagal_mulai_sweeping_jika_bukan_mangkir()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu', 
        ]);
        
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/mulai-sweeping');
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Data ini bukan mangkir. Tidak bisa dilakukan sweeping.');
    }

    // ==========================================
    // 3. LOGIKA KUNCIAN (LOCKED PAST VISITS)
    // ==========================================
    
    public function test_kader_gagal_revisi_kunjungan_lampau_karena_dikunci()
    {
        $jadwalLampau = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => Carbon::yesterday(),
            'status_acc' => 'disetujui',
            'status' => 'selesai',
            'created_by' => $this->admin->id,
        ]);
        
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $jadwalLampau->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::yesterday(),
            'status_pelayanan' => 'selesai',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $payloadUkur = ['berat_badan' => 60.5, 'lila' => 26.5];
        
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/ukur', $payloadUkur);
        
        $response->assertStatus(403)
                 ->assertJsonPath('message', 'Data kunjungan telah dikunci. Hanya Bidan yang dapat merevisi riwayat lama.');
    }
    
    public function test_bidan_bisa_revisi_kunjungan_lampau()
    {
        $jadwalLampau = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => Carbon::yesterday(),
            'status_acc' => 'disetujui',
            'status' => 'selesai',
            'created_by' => $this->admin->id,
        ]);
        
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $jadwalLampau->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::yesterday(),
            'status_pelayanan' => 'selesai',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $payloadUkur = ['berat_badan' => 60.5, 'lila' => 26.5];
        
        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/ukur', $payloadUkur);
        $response->assertStatus(200);
    }

    // ==========================================
    // 4. ALUR 5 LANGKAH YANG BERURUTAN
    // ==========================================
    
    public function test_gagal_check_in_jika_belum_bersalin()
    {
        $bumilLain = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
        Kehamilan::create([
            'ibu_hamil_id' => $bumilLain->id,
            'hpht' => Carbon::now()->subMonths(9)->format('Y-m-d'),
            'status' => 'aktif', // Masih hamil
            'kehamilan_ke' => 1
        ]);
        
        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/nifas/check-in', [
            'id' => $bumilLain->id
        ]);

        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Ibu ini belum memiliki catatan persalinan.');
    }

    public function test_gagal_check_in_jika_lewat_42_hari_masa_nifas()
    {
        $bumilLain = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
        Kehamilan::create([
            'ibu_hamil_id' => $bumilLain->id,
            'hpht' => Carbon::now()->subMonths(11)->format('Y-m-d'),
            'tanggal_selesai' => Carbon::now()->subDays(45)->format('Y-m-d'),
            'status' => 'selesai',
            'kehamilan_ke' => 1
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/nifas/check-in', [
            'id' => $bumilLain->id
        ]);

        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Masa Nifas ibu ini (42 hari pasca-salin) telah terlewati.');
    }

    public function test_gagal_catat_buku_kia_jika_belum_ukur()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/catat');
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Akses ditolak. Pasien belum melewati Langkah 2 atau tidak sedang dalam antrean Langkah 3.');
    }

    public function test_gagal_tindakan_medis_jika_belum_catat_buku_kia()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_3', 
            'jenis_kunjungan' => 'posyandu',
        ]);

        $payloadTindakan = ['tekanan_darah' => '120/80', 'pemberian_vit_a' => true];
        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/tindakan', $payloadTindakan);
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Akses ditolak. Pasien belum melewati Langkah 3.');
    }

    public function test_gagal_edukasi_jika_belum_tindakan_medis()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_4',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $payloadEdukasi = ['edukasi' => 'ASI Eksklusif', 'menyusui' => true];
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/edukasi', $payloadEdukasi);
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Akses ditolak. Pasien belum melewati Langkah 4.');
    }

    // ==========================================
    // 5. ALUR POSITIF PENUH & FITUR LAINNYA
    // ==========================================
    
    public function test_alur_positif_pelayanan_5_langkah()
    {
        // Langkah 1: Check-in
        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/nifas/check-in', [
            'id' => $this->bumil->id
        ]);
        $response->assertStatus(201)->assertJsonPath('data.status_pelayanan', 'antri_meja_2');
        $kunjunganId = $response->json('data.id');

        // Langkah 2: Ukur
        $payloadUkur = ['berat_badan' => 60.5, 'lila' => 26.5];
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjunganId . '/ukur', $payloadUkur);
        $response->assertStatus(200)->assertJsonPath('data.status_pelayanan', 'antri_meja_3');

        // Langkah 3: Catat
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjunganId . '/catat');
        $response->assertStatus(200)->assertJsonPath('data.status_pelayanan', 'antri_meja_4');

        // Langkah 4: Tindakan
        $payloadTindakan = ['tekanan_darah' => '120/80', 'pemberian_vit_a' => true];
        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjunganId . '/tindakan', $payloadTindakan);
        $response->assertStatus(200)->assertJsonPath('data.status_pelayanan', 'antri_meja_5');

        // Langkah 5: Edukasi
        $payloadEdukasi = ['edukasi' => 'ASI Eksklusif', 'menyusui' => true];
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjunganId . '/edukasi', $payloadEdukasi);
        $response->assertStatus(200)->assertJsonPath('data.status_pelayanan', 'selesai');
    }

    public function test_kader_gagal_check_in_nifas_posyandu_lain()
    {
        $bumilLain = IbuHamil::factory()->create(['posyandu_id' => $this->posyanduLain->id]);
        Kehamilan::create([
            'ibu_hamil_id' => $bumilLain->id,
            'hpht' => Carbon::now()->subMonths(10)->format('Y-m-d'),
            'tanggal_selesai' => Carbon::now()->subDays(10)->format('Y-m-d'),
            'status' => 'selesai',
            'kehamilan_ke' => 1
        ]);
        
        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/nifas/check-in', [
            'id' => $bumilLain->id
        ]);
        $response->assertStatus(404);
    }
    
    public function test_gagal_check_in_jika_sudah_check_in_hari_ini()
    {
        KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/nifas/check-in', [
            'id' => $this->bumil->id
        ]);
        $response->assertStatus(422);
    }
    
    public function test_gagal_check_in_jika_jadwal_tidak_aktif()
    {
        $this->jadwal->update(['status' => 'terjadwal']); // Make it inactive

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/nifas/check-in', [
            'id' => $this->bumil->id
        ]);
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Gagal Mendaftar: Sesi Posyandu belum dibuka oleh Bidan.');
    }

    public function test_langkah_2_gagal_jika_validasi_kosong_atau_negatif()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);

        // Empty payload
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/ukur', []);
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['berat_badan', 'lila']);

        // Negative values
        $payloadNegative = ['berat_badan' => -5, 'lila' => -10];
        $responseNegative = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/nifas/' . $kunjungan->id . '/ukur', $payloadNegative);
        $responseNegative->assertStatus(422)
                         ->assertJsonValidationErrors(['berat_badan', 'lila']);
    }
    
    public function test_kader_bisa_batalkan_kunjungan_di_meja_2()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->deleteJson('/api/v1/kunjungan/nifas/' . $kunjungan->id);
        $response->assertStatus(200);
        $this->assertSoftDeleted('kunjungan_nifas', ['id' => $kunjungan->id]);
    }

    public function test_kader_gagal_batalkan_kunjungan_jika_sudah_lewat_meja_2()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_3', 
            'jenis_kunjungan' => 'posyandu',
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->deleteJson('/api/v1/kunjungan/nifas/' . $kunjungan->id);
        $response->assertStatus(422);
    }
    
    public function test_semua_role_bisa_melihat_detail_kunjungan()
    {
        $kunjungan = KunjunganNifas::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'kehamilan_id' => $this->kehamilan->id,
            'tanggal_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $semuaRole = array_merge([$this->kader, $this->bidan, $this->nakes], $this->allOtherRoles);

        foreach ($semuaRole as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/kunjungan/nifas/' . $kunjungan->id);
            $response->assertStatus(200)
                     ->assertJsonPath('success', true);
        }
    }

    public function test_check_in_nifas_mencatat_tanggal_kunjungan_sama_dengan_tanggal_sesi()
    {
        $this->actingAs($this->kader, 'sanctum')
             ->postJson('/api/v1/kunjungan/nifas/check-in', ['id' => $this->bumil->id])
             ->assertStatus(201);

        $kunjungan = \App\Models\KunjunganNifas::where('kehamilan_id', $this->kehamilan->id)->firstOrFail();
        $this->assertSame(Carbon::today()->format('Y-m-d'), $kunjungan->tanggal_kunjungan->format('Y-m-d'));
        $this->assertSame(Carbon::today()->format('Y-m-d'), (string) \DB::table('kunjungan_nifas')->where('id', $kunjungan->id)->value('tanggal_kunjungan'));
    }

    public function test_check_in_nifas_ditolak_jika_hanya_ada_sesi_aktif_lama()
    {
        $this->jadwal->update(['tanggal_sesi' => Carbon::yesterday()->format('Y-m-d')]);

        $response = $this->actingAs($this->kader, 'sanctum')
             ->postJson('/api/v1/kunjungan/nifas/check-in', ['id' => $this->bumil->id])
             ->assertStatus(422);

        $this->assertStringContainsString('belum ditutup', $response->json('message'));
    }
}
