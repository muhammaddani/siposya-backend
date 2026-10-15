<?php

namespace Tests\Feature\Api\Pelayanan;

use App\Models\Balita;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KunjunganBalitaControllerTest extends TestCase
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
        
        $this->balita = Balita::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tgl_lahir' => Carbon::now()->subMonths(10)->format('Y-m-d')
        ]);
    }
    
    // ==========================================
    // 1. RBAC (Perizinan 8 Role) SESI LIVE
    // ==========================================
    
    public function test_selain_kader_ditolak_melakukan_checkin()
    {
        // Bidan, Nakes, dan semua role global dilarang check-in
        $roles = array_merge([$this->bidan, $this->nakes], $this->allOtherRoles);

        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->postJson('/api/v1/kunjungan/balita/check-in', [
                'id' => $this->balita->id
            ]);
            $response->assertStatus(403);
        }
    }

    public function test_selain_kader_ditolak_melakukan_langkah_2_3_5_saat_sesi_live()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);
        
        // Bidan, Nakes dan global roles dilarang input meja 2, 3, 5 saat live
        $roles = array_merge([$this->bidan, $this->nakes], $this->allOtherRoles);

        foreach ($roles as $roleUser) {
            $payloadUkur = ['berat' => 10.5, 'tinggi' => 75.0, 'cara_ukur' => 'terlentang'];
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/ukur', $payloadUkur);
            $response->assertStatus(403);
            
            // Catat (Meja 3) - ganti status dulu agar lolos validasi langkah
            $kunjungan->update(['status_pelayanan' => 'antri_meja_3']);
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/catat');
            $response->assertStatus(403);
            
            // Edukasi (Meja 5) - ganti status dulu
            $kunjungan->update(['status_pelayanan' => 'antri_meja_5']);
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/edukasi', ['mt_pangan_lokal' => false, 'mbg' => false, 'kelas_ibu_balita' => false, 'edukasi' => true]);
            $response->assertStatus(403);
        }
    }

    public function test_selain_nakes_dan_bidan_ditolak_melakukan_langkah_4_saat_sesi_live()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_4',
            'jenis_kunjungan' => 'posyandu',
        ]);
        
        // Kader dan global roles dilarang input meja 4 saat live
        $roles = array_merge([$this->kader], $this->allOtherRoles);

        $payloadTindakan = ['vit_a' => true, 'imunisasi' => false, 'checklist_perkembangan_lengkap' => false, 'rujuk' => false];
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/tindakan', $payloadTindakan);
            $response->assertStatus(403);
        }
    }

    // ==========================================
    // 2. LOGIKA SWEEPING (KUNJUNGAN RUMAH)
    // ==========================================
    
    public function test_role_operasional_bisa_akses_langkah_4_saat_sweeping()
    {
        // Kader yang tadinya dilarang di Meja 4, SAAT SWEEPING BOLEH mengakses meja 4
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_4',
            'jenis_kunjungan' => 'kunjungan_rumah', // <-- Kuncinya di sini
        ]);

        $payload = ['vit_a' => true, 'imunisasi' => false, 'checklist_perkembangan_lengkap' => false, 'rujuk' => false];
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/tindakan', $payload);
        $response->assertStatus(200);
    }
    
    public function test_role_non_operasional_ditolak_akses_seluruh_tindakan_sweeping()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'kunjungan_rumah', 
        ]);
        
        $payloadUkur = ['berat' => 10.5, 'tinggi' => 75.0, 'cara_ukur' => 'terlentang'];
        foreach ($this->allOtherRoles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/ukur', $payloadUkur);
            $response->assertStatus(403);
        }
    }

    public function test_gagal_mulai_sweeping_jika_bukan_mangkir()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2', // Bukan mangkir
            'jenis_kunjungan' => 'posyandu', 
        ]);
        
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/mulai-sweeping');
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
        
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $jadwalLampau->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::yesterday(),
            'status_pelayanan' => 'selesai',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $payload = ['berat' => 10.5, 'tinggi' => 75.0, 'cara_ukur' => 'terlentang'];
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/ukur', $payload);
        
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
        
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $jadwalLampau->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::yesterday(),
            'status_pelayanan' => 'selesai',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $payload = ['berat' => 10.5, 'tinggi' => 75.0, 'cara_ukur' => 'terlentang'];
        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/ukur', $payload);
        $response->assertStatus(200);
    }

    // ==========================================
    // 4. ALUR 5 LANGKAH YANG BERURUTAN
    // ==========================================
    
    public function test_gagal_catat_buku_kia_jika_belum_ukur()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2', // Masih di langkah 2
            'jenis_kunjungan' => 'posyandu',
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/catat');
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Akses ditolak. Balita belum melewati Langkah 2 atau tidak sedang dalam antrean Langkah 3.');
    }

    public function test_gagal_tindakan_medis_jika_belum_catat_buku_kia()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_3', // Masih di langkah 3
            'jenis_kunjungan' => 'posyandu',
        ]);

        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/tindakan', ['vit_a' => true, 'imunisasi' => false, 'checklist_perkembangan_lengkap' => false, 'rujuk' => false]);
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Akses ditolak. Pasien belum melewati Langkah 3.');
    }

    public function test_gagal_edukasi_jika_belum_tindakan_medis()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_4', // Masih di langkah 4
            'jenis_kunjungan' => 'posyandu',
        ]);

        $payload = ['mt_pangan_lokal' => false, 'mbg' => false, 'kelas_ibu_balita' => false, 'edukasi' => true];
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/edukasi', $payload);
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Akses ditolak. Pasien belum melewati Langkah 4.');
    }

    // ==========================================
    // 5. ALUR POSITIF PENUH & FITUR LAINNYA
    // ==========================================
    
    public function test_checkbox_yang_selalu_tampil_wajib_dikirim_tetapi_yang_bersyarat_umur_tidak()
    {
        // BE4#9: key yang tidak dikirim tersimpan null (tidak diisi), bukan false (tidak diberikan),
        // padahal status tetap maju. Checkbox bersyarat umur (vit A, obat cacing, ASI, MPASI)
        // memang tidak dikirim FE saat nonaktif, jadi tetap opsional.
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id, 'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(), 'status_pelayanan' => 'antri_meja_4', 'jenis_kunjungan' => 'posyandu',
        ]);

        $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/tindakan', [])
             ->assertStatus(422)->assertJsonValidationErrors(['imunisasi', 'checklist_perkembangan_lengkap', 'rujuk']);
        $this->assertSame('antri_meja_4', $kunjungan->fresh()->status_pelayanan);

        // Tanpa vit_a & obat_cacing (bersyarat umur): diterima, dan semua "tidak" tersimpan false.
        $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/tindakan', [
            'imunisasi' => false, 'checklist_perkembangan_lengkap' => false, 'rujuk' => false,
        ])->assertStatus(200);
        $this->assertFalse($kunjungan->fresh()->imunisasi);
        $this->assertNull($kunjungan->fresh()->vit_a);

        $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/edukasi', ['edukasi' => true])
             ->assertStatus(422)->assertJsonValidationErrors(['mt_pangan_lokal', 'mbg', 'kelas_ibu_balita']);
        $this->assertSame('antri_meja_5', $kunjungan->fresh()->status_pelayanan);
    }

    public function test_isian_bersyarat_umur_ditolak_di_luar_batas_umur_pada_tanggal_kunjungan()
    {
        // Dulu hanya FE yang menonaktifkan isian ini; lewat API bayi 10 bulan bisa "mendapat" obat cacing.
        $buat = function (int $umurBulan, string $status) {
            $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => Carbon::today()->subMonths($umurBulan)->subDays(2)->format('Y-m-d')]);

            return KunjunganBalita::create([
                'jadwal_posyandu_id' => $this->jadwal->id, 'balita_id' => $balita->id,
                'tgl_kunjungan' => Carbon::today(), 'status_pelayanan' => $status, 'jenis_kunjungan' => 'posyandu',
            ]);
        };
        $tindakan = ['imunisasi' => false, 'checklist_perkembangan_lengkap' => true, 'rujuk' => false];
        $edukasi = ['mt_pangan_lokal' => false, 'mbg' => false, 'kelas_ibu_balita' => false, 'edukasi' => true];

        // 12 bulan: obat cacing ditolak (kartu bantu: 0-12 bulan kosong); vitamin A boleh.
        $k12 = $buat(12, 'antri_meja_4');
        $this->actingAs($this->bidan, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k12->id}/tindakan", $tindakan + ['obat_cacing' => true])
            ->assertStatus(422)->assertJsonValidationErrors(['obat_cacing'])
            ->assertJsonPath('errors.obat_cacing.0', 'Obat cacing hanya untuk balita usia 13 bulan ke atas (usia saat kunjungan: 12 bulan).');
        $this->assertSame('antri_meja_4', $k12->fresh()->status_pelayanan);
        $this->actingAs($this->bidan, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k12->id}/tindakan", $tindakan + ['vit_a' => true, 'obat_cacing' => false])
            ->assertOk();

        // 13 bulan: obat cacing boleh.
        $k13 = $buat(13, 'antri_meja_4');
        $this->actingAs($this->bidan, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k13->id}/tindakan", $tindakan + ['obat_cacing' => true])
            ->assertOk();

        // 4 bulan: vitamin A dan MPASI ditolak; ASI boleh.
        $k4 = $buat(4, 'antri_meja_4');
        $this->actingAs($this->bidan, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k4->id}/tindakan", $tindakan + ['vit_a' => true])
            ->assertStatus(422)->assertJsonValidationErrors(['vit_a']);
        $k4->update(['status_pelayanan' => 'antri_meja_5']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k4->id}/edukasi", $edukasi + ['mpasi_mbs_prohe_sesuai' => true])
            ->assertStatus(422)->assertJsonValidationErrors(['mpasi_mbs_prohe_sesuai']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k4->id}/edukasi", $edukasi + ['asi_eksklusif' => true])
            ->assertOk();

        // 25 bulan: ASI ditolak; nilai "tidak" (false) tetap boleh dikirim.
        $k25 = $buat(25, 'antri_meja_5');
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k25->id}/edukasi", $edukasi + ['asi_eksklusif' => true])
            ->assertStatus(422)->assertJsonValidationErrors(['asi_eksklusif']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k25->id}/edukasi", $edukasi + ['asi_eksklusif' => false])
            ->assertOk();
    }

    public function test_alur_positif_pelayanan_5_langkah()
    {
        // Langkah 1: Check-in oleh Kader
        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/balita/check-in', [
            'id' => $this->balita->id
        ]);
        $response->assertStatus(201)->assertJsonPath('data.status_pelayanan', 'antri_meja_2');
        $kunjunganId = $response->json('data.id');

        // Langkah 2: Ukur oleh Kader
        $payloadUkur = ['berat' => 10.5, 'tinggi' => 75.0, 'cara_ukur' => 'terlentang'];
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjunganId . '/ukur', $payloadUkur);
        $response->assertStatus(200)->assertJsonPath('data.status_pelayanan', 'antri_meja_3');

        // Langkah 3: Catat KIA oleh Kader
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjunganId . '/catat');
        $response->assertStatus(200)->assertJsonPath('data.status_pelayanan', 'antri_meja_4');

        // Langkah 4: Tindakan oleh Bidan
        $payloadTindakan = ['vit_a' => true, 'imunisasi' => true, 'checklist_perkembangan_lengkap' => false, 'rujuk' => false];
        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjunganId . '/tindakan', $payloadTindakan);
        $response->assertStatus(200)->assertJsonPath('data.status_pelayanan', 'antri_meja_5');

        // Langkah 5: Edukasi oleh Kader
        $payloadEdukasi = ['mt_pangan_lokal' => false, 'mbg' => false, 'kelas_ibu_balita' => false, 'edukasi' => true];
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjunganId . '/edukasi', $payloadEdukasi);
        $response->assertStatus(200)->assertJsonPath('data.status_pelayanan', 'selesai');
    }

    public function test_kader_gagal_check_in_balita_posyandu_lain()
    {
        $balitaLain = Balita::factory()->create(['posyandu_id' => $this->posyanduLain->id]);
        
        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/balita/check-in', [
            'id' => $balitaLain->id
        ]);
        $response->assertStatus(404); // Karena scope global tidak mengizinkan load balita posyandu lain
    }

    public function test_gagal_check_in_jika_sudah_check_in_hari_ini()
    {
        KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/balita/check-in', [
            'id' => $this->balita->id
        ]);
        $response->assertStatus(422);
    }
    
    public function test_gagal_check_in_jika_balita_sudah_60_bulan_pada_tanggal_sesi()
    {
        // Belum diluluskan (lulus awal bulan depan), tetapi pada tanggal sesi sudah 60 bulan.
        $balita = Balita::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tgl_lahir' => Carbon::today()->subMonths(60)->format('Y-m-d'),
        ]);

        $this->actingAs($this->kader, 'sanctum')
             ->postJson('/api/v1/kunjungan/balita/check-in', ['id' => $balita->id])
             ->assertStatus(422);

        $this->assertDatabaseMissing('kunjungan_balitas', ['balita_id' => $balita->id]);
    }

    public function test_gagal_check_in_jika_jadwal_tidak_aktif()
    {
        $this->jadwal->update(['status' => 'terjadwal']); // Make it inactive

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/balita/check-in', [
            'id' => $this->balita->id
        ]);
        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Gagal Mendaftar: Sesi Posyandu belum dibuka oleh Bidan.');
    }

    public function test_langkah_2_gagal_jika_validasi_kosong_atau_negatif()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);

        // Empty payload
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/ukur', []);
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['berat', 'tinggi', 'cara_ukur']);

        // Negative values
        $payloadNegative = ['berat' => -5, 'tinggi' => -10, 'cara_ukur' => 'berdiri'];
        $responseNegative = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $kunjungan->id . '/ukur', $payloadNegative);
        $responseNegative->assertStatus(422)
                         ->assertJsonValidationErrors(['berat', 'tinggi']);
    }
    
    public function test_kader_bisa_batalkan_kunjungan_di_meja_2()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->deleteJson('/api/v1/kunjungan/balita/' . $kunjungan->id);
        $response->assertStatus(200);
        $this->assertSoftDeleted('kunjungan_balitas', ['id' => $kunjungan->id]);
    }

    public function test_kader_gagal_batalkan_kunjungan_jika_sudah_lewat_meja_2()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_3', 
            'jenis_kunjungan' => 'posyandu',
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->deleteJson('/api/v1/kunjungan/balita/' . $kunjungan->id);
        $response->assertStatus(422);
    }
    
    public function test_semua_role_bisa_melihat_detail_kunjungan()
    {
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);

        $semuaRole = array_merge([$this->kader, $this->bidan, $this->nakes], $this->allOtherRoles);

        foreach ($semuaRole as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/kunjungan/balita/' . $kunjungan->id);
            $response->assertStatus(200)
                     ->assertJsonPath('success', true);
        }
    }

    public function test_check_in_ditolak_jika_hanya_ada_sesi_aktif_lama_yang_belum_ditutup()
    {
        // Sesi kemarin lupa ditutup; tidak ada sesi hari ini.
        $this->jadwal->update(['tanggal_sesi' => Carbon::yesterday()->format('Y-m-d')]);

        $response = $this->actingAs($this->kader, 'sanctum')
             ->postJson('/api/v1/kunjungan/balita/check-in', ['id' => $this->balita->id])
             ->assertStatus(422);

        $this->assertStringContainsString('belum ditutup', $response->json('message'));
        $this->assertDatabaseMissing('kunjungan_balitas', ['balita_id' => $this->balita->id]);
    }

    public function test_database_menolak_kunjungan_ganda_untuk_sesi_yang_sama()
    {
        // Pengaman terakhir terhadap check-in bersamaan (race condition).
        $data = [
            'balita_id' => $this->balita->id,
            'jadwal_posyandu_id' => $this->jadwal->id,
            'tgl_kunjungan' => Carbon::today()->format('Y-m-d'),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ];
        KunjunganBalita::create($data);

        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        KunjunganBalita::create($data);
    }

    public function test_check_in_ulang_boleh_setelah_kunjungan_dibatalkan()
    {
        $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/balita/check-in', ['id' => $this->balita->id])->assertStatus(201);
        KunjunganBalita::where('balita_id', $this->balita->id)->first()->delete(); // soft delete (batal)

        $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/balita/check-in', ['id' => $this->balita->id])->assertStatus(201);
    }
}
