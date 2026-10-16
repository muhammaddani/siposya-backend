<?php

namespace Tests\Feature\Api\Pelayanan;

use App\Models\Balita;
use App\Models\EvaluasiMpasiBalita;
use App\Models\JadwalPosyandu;
use App\Models\JadwalMonitoringMpasi;
use App\Models\KunjunganBalita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluasiMpasiBalitaControllerTest extends TestCase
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

        $this->petugas_gizi_assigned = User::factory()->create(['role' => 'petugas_gizi']);
        $this->petugas_gizi_assigned->posyandus()->attach($this->posyandu->id);
        
        $this->petugas_gizi_unassigned = User::factory()->create(['role' => 'petugas_gizi']);
        
        $this->koordinator_gizi = User::factory()->create(['role' => 'koordinator_gizi']);
        
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->kepala_puskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);
        $this->koordinator_imunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);

        // Roles totally blocked by route middleware
        $this->routeBlockedRoles = [
            $this->admin, $this->kepala_puskesmas, $this->koordinator_imunisasi
        ];

        // All 8 roles for read-only tests
        $this->all8Roles = array_merge(
            [$this->kader, $this->bidan, $this->nakes, $this->petugas_gizi_assigned, $this->petugas_gizi_unassigned, $this->koordinator_gizi],
            $this->routeBlockedRoles
        );

        // Jadwal hari ini
        $this->jadwal = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => Carbon::today(),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
            'created_by' => $this->admin->id,
        ]);
        
        $this->jadwal->petugas()->attach($this->nakes->id);
        
        $this->jadwalMpasi = JadwalMonitoringMpasi::create([
            'posyandu_id' => $this->posyandu->id,
            'jadwal_posyandu_id' => $this->jadwal->id,
            'status_acc' => 'disetujui',
            'dijadwalkan_oleh' => $this->admin->id,
            'acc_oleh' => $this->admin->id,
        ]);
        
        $this->jadwalMpasi->petugas()->attach($this->petugas_gizi_assigned->id);
        
        $this->balita = Balita::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tgl_lahir' => Carbon::now()->subMonths(10)->format('Y-m-d'), // 10 bulan
        ]);
        
        $this->payloadStore = [
            'balita_id' => $this->balita->id, // FE mengirim integer (primary key di-cast int)
            'jadwal_mpasi_id' => $this->jadwalMpasi->id,
            'tanggal_monitoring' => Carbon::today()->format('Y-m-d'),
            'asi' => true,
            'mpasi_sereal' => true,
            'mpasi_kacang' => false,
            'mpasi_susu' => false,
            'mpasi_daging_unggas' => true,
            'mpasi_telur' => true,
            'mpasi_buah_sayur_vita' => true,
            'mpasi_buah_sayur_lain' => false,
            'dapat_intervensi' => false,
        ];
    }
    
    // ==========================================
    // 1. ROUTE MIDDLEWARE BLOCK
    // ==========================================
    
    public function test_role_global_selain_gizi_ditolak_oleh_route_middleware()
    {
        foreach ($this->routeBlockedRoles as $roleUser) {
            $responseStore = $this->actingAs($roleUser, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore);
            $responseStore->assertStatus(403);
            
            $responseUpdate = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/monitoring-mpasi/999', []);
            $responseUpdate->assertStatus(403);
            
            $responseDelete = $this->actingAs($roleUser, 'sanctum')->deleteJson('/api/v1/monitoring-mpasi/999');
            $responseDelete->assertStatus(403);
        }
    }

    // ==========================================
    // 2. STORE ACCESS LOGIC
    // ==========================================
    
    public function test_selain_kader_ditolak_buat_evaluasi_saat_sesi_live()
    {
        KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_5', // evaluasi dicatat di Langkah 5
            'jenis_kunjungan' => 'posyandu',
        ]);

        $blockedRoles = [$this->bidan, $this->nakes, $this->petugas_gizi_assigned, $this->koordinator_gizi];

        foreach ($blockedRoles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore);
            $response->assertStatus(403)
                     ->assertJsonPath('message', 'Akses ditolak. Saat sesi Posyandu, form awal MPASI hanya boleh diisi oleh Kader.');
        }
        
        // Kader harusnya berhasil
        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore);
        $response->assertStatus(201);
    }
    
    public function test_evaluasi_ditolak_sebelum_kunjungan_sampai_langkah_5()
    {
        // P2: dulu kunjungan Langkah 2 diterima; bila kemudian dibatalkan/mangkir evaluasinya tertinggal.
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id, 'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(), 'status_pelayanan' => 'antri_meja_2', 'jenis_kunjungan' => 'posyandu',
        ]);
        $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore)
            ->assertStatus(422)->assertJsonPath('message', 'Evaluasi MPASI dicatat di Langkah 5. Selesaikan langkah sebelumnya terlebih dahulu.');

        // Kunjungan rumah yang belum diukur juga ditolak.
        $kunjungan->update(['jenis_kunjungan' => 'kunjungan_rumah']);
        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore)
            ->assertStatus(422)->assertJsonPath('message', 'Isi pengukuran (Langkah 2) kunjungan rumah ini terlebih dahulu sebelum evaluasi MPASI.');
        $this->assertSame(0, EvaluasiMpasiBalita::count());
    }

    public function test_role_medis_operasional_bisa_buat_evaluasi_saat_sweeping()
    {
        KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'kunjungan_rumah', // SWEEPING
            'kader_pengukur_id' => $this->kader->id, // sudah diukur (Langkah 2)
        ]);

        // Nakes & Bidan yang tadi diblok, sekarang diizinkan
        $responseBidan = $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore);
        $responseBidan->assertStatus(201);
    }

    public function test_ahli_gizi_tetap_ditolak_buat_evaluasi_meski_sweeping()
    {
        KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'kunjungan_rumah', // SWEEPING
            'kader_pengukur_id' => $this->kader->id, // sudah diukur (Langkah 2)
        ]);

        $giziRoles = [$this->petugas_gizi_assigned, $this->koordinator_gizi];
        
        foreach ($giziRoles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore);
            $response->assertStatus(403)
                     ->assertJsonPath('message', 'Akses ditolak. Saat sweeping, form awal MPASI hanya boleh diisi oleh Kader, Bidan, atau Nakes.');
        }
    }

    // ==========================================
    // 3. UPDATE ACCESS LOGIC
    // ==========================================

    public function test_hanya_kader_dan_ahli_gizi_bisa_revisi_evaluasi_hari_ini_saat_sesi_live()
    {
        KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'posyandu',
        ]);
        
        $evaluasi = EvaluasiMpasiBalita::create(array_merge($this->payloadStore, ['created_by' => $this->kader->id]));
        $payloadUpdate = [
            'tanggal_monitoring' => Carbon::today()->format('Y-m-d'),
            'mpasi_sereal' => false
        ];

        // Bidan & Nakes DITOLAK
        foreach ([$this->bidan, $this->nakes] as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/monitoring-mpasi/' . $evaluasi->id, $payloadUpdate);
            $response->assertStatus(403)
                     ->assertJsonPath('message', 'Hanya Kader (pembuat input) atau Petugas Gizi (pengawas) yang dapat mengedit data MPASI saat sesi Posyandu.');
        }

        // Kader BERHASIL
        $response = $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/monitoring-mpasi/' . $evaluasi->id, $payloadUpdate);
        $response->assertStatus(200);
        
        // Petugas Gizi BERHASIL
        $response = $this->actingAs($this->petugas_gizi_assigned, 'sanctum')->putJson('/api/v1/monitoring-mpasi/' . $evaluasi->id, $payloadUpdate);
        $response->assertStatus(200);
    }

    public function test_bidan_nakes_bisa_revisi_evaluasi_hari_ini_saat_sweeping()
    {
        KunjunganBalita::create([
            'jadwal_posyandu_id' => $this->jadwal->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'kunjungan_rumah', // SWEEPING
        ]);
        
        $evaluasi = EvaluasiMpasiBalita::create(array_merge($this->payloadStore, ['created_by' => $this->kader->id]));
        $payloadUpdate = [
            'tanggal_monitoring' => Carbon::today()->format('Y-m-d'),
            'mpasi_sereal' => false
        ];

        // Bidan yang tadi ditolak, sekarang diizinkan karena sweeping
        $response = $this->actingAs($this->bidan, 'sanctum')->putJson('/api/v1/monitoring-mpasi/' . $evaluasi->id, $payloadUpdate);
        $response->assertStatus(200);
    }
    
    public function test_hanya_ahli_gizi_yang_bisa_revisi_evaluasi_lampau()
    {
        $jadwalLampau = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => Carbon::yesterday(),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
            'created_by' => $this->admin->id,
        ]);
        
        $jadwalMpasiLampau = JadwalMonitoringMpasi::create([
            'posyandu_id' => $this->posyandu->id,
            'jadwal_posyandu_id' => $jadwalLampau->id,
            'status_acc' => 'disetujui',
            'dijadwalkan_oleh' => $this->admin->id,
            'acc_oleh' => $this->admin->id,
        ]);
        $jadwalMpasiLampau->petugas()->attach($this->petugas_gizi_assigned->id);
        
        $evaluasi = EvaluasiMpasiBalita::create(array_merge($this->payloadStore, [
            'jadwal_mpasi_id' => $jadwalMpasiLampau->id,
            'tanggal_monitoring' => Carbon::yesterday()->format('Y-m-d'),
            'created_by' => $this->kader->id
        ]));
        
        $payloadUpdate = [
            'tanggal_monitoring' => Carbon::yesterday()->format('Y-m-d'),
            'mpasi_sereal' => false
        ];

        // Kader, Bidan, Nakes DITOLAK
        foreach ([$this->kader, $this->bidan, $this->nakes] as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/monitoring-mpasi/' . $evaluasi->id, $payloadUpdate);
            $response->assertStatus(403)
                     ->assertJsonPath('message', 'Data riwayat MPASI terkunci. Revisi histori HANYA boleh dilakukan oleh Petugas Gizi atau Koordinator Gizi.');
        }

        // Petugas Gizi Unassigned DITOLAK (oleh Service)
        $response = $this->actingAs($this->petugas_gizi_unassigned, 'sanctum')->putJson('/api/v1/monitoring-mpasi/' . $evaluasi->id, $payloadUpdate);
        $response->assertStatus(403)
                 ->assertJsonPath('message', 'Akses ditolak. Anda tidak dapat merevisi riwayat MPASI karena Anda bukan petugas yang ditugaskan pada jadwal tersebut.');

        // Koordinator Gizi & Petugas Gizi Assigned BERHASIL
        foreach ([$this->petugas_gizi_assigned, $this->koordinator_gizi] as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->putJson('/api/v1/monitoring-mpasi/' . $evaluasi->id, $payloadUpdate);
            $response->assertStatus(200);
        }
    }

    // ==========================================
    // 4. DESTROY ACCESS LOGIC
    // ==========================================

    public function test_hanya_ahli_gizi_yang_bisa_hapus_evaluasi()
    {
        $evaluasi = EvaluasiMpasiBalita::create(array_merge($this->payloadStore, ['created_by' => $this->kader->id]));

        // Kader, Bidan, Nakes DITOLAK
        foreach ([$this->kader, $this->bidan, $this->nakes] as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->deleteJson('/api/v1/monitoring-mpasi/' . $evaluasi->id);
            $response->assertStatus(403)
                     ->assertJsonPath('message', 'Akses ditolak. Hak menghapus rekam medis MPASI HANYA dimiliki oleh Ahli Gizi.');
        }
        
        // Petugas Gizi Assigned BERHASIL
        $response = $this->actingAs($this->petugas_gizi_assigned, 'sanctum')->deleteJson('/api/v1/monitoring-mpasi/' . $evaluasi->id);
        $response->assertStatus(200);
        $this->assertSoftDeleted('evaluasi_mpasi_balitas', ['id' => $evaluasi->id]);
        
        $evaluasi2 = EvaluasiMpasiBalita::create(array_merge($this->payloadStore, ['created_by' => $this->kader->id]));
        
        // Koordinator Gizi BERHASIL
        $response = $this->actingAs($this->koordinator_gizi, 'sanctum')->deleteJson('/api/v1/monitoring-mpasi/' . $evaluasi2->id);
        $response->assertStatus(200);
        $this->assertSoftDeleted('evaluasi_mpasi_balitas', ['id' => $evaluasi2->id]);
        $this->assertSoftDeleted('evaluasi_mpasi_balitas', ['id' => $evaluasi->id]);
    }

    // ==========================================
    // 5. BUSINESS LOGIC & READ-ONLY
    // ==========================================

    public function test_semua_role_bisa_melihat_daftar_evaluasi_mpasi_balita()
    {
        foreach ($this->all8Roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/monitoring-mpasi/balita/' . $this->balita->id);
            $response->assertStatus(200)
                     ->assertJsonPath('success', true);
        }
    }

    public function test_gagal_simpan_jika_usia_tidak_sesuai()
    {
        // 3 bulan (Terlalu kecil)
        $balitaKecil = Balita::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tgl_lahir' => Carbon::now()->subMonths(3)->format('Y-m-d'),
        ]);

        $payloadKecil = array_merge($this->payloadStore, ['balita_id' => $balitaKecil->id]);

        $responseKecil = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $payloadKecil);
        $responseKecil->assertStatus(422)
                      ->assertJsonValidationErrors(['tanggal_monitoring']);
                      
        // 24 bulan (Terlalu besar)
        $balitaBesar = Balita::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tgl_lahir' => Carbon::now()->subMonths(24)->format('Y-m-d'),
        ]);

        $payloadBesar = array_merge($this->payloadStore, ['balita_id' => $balitaBesar->id]);

        $responseBesar = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $payloadBesar);
        $responseBesar->assertStatus(422)
                      ->assertJsonValidationErrors(['tanggal_monitoring']);
    }

    // ==========================================
    // 6. INTEGRITAS TAUTAN & TANGGAL (BE3#11, BE3#12)
    // ==========================================

    private function checkIn(JadwalPosyandu $sesi, array $attr = []): KunjunganBalita
    {
        return KunjunganBalita::create(array_merge([
            'jadwal_posyandu_id' => $sesi->id,
            'balita_id' => $this->balita->id,
            'tgl_kunjungan' => Carbon::parse($sesi->tanggal_sesi)->toDateString(),
            'status_pelayanan' => 'antri_meja_5',
            'jenis_kunjungan' => 'posyandu',
        ], $attr));
    }

    public function test_evaluasi_ditolak_bila_jadwal_mpasi_milik_sesi_posyandu_lain()
    {
        // Kader berhak di kedua posyandu, jadi yang diuji adalah aturan tautan, bukan hak wilayah.
        $this->kader->posyandus()->attach($this->posyanduLain->id);
        $this->checkIn($this->jadwal);

        $sesiLain = JadwalPosyandu::create([
            'posyandu_id' => $this->posyanduLain->id, 'tanggal_sesi' => Carbon::today(),
            'status_acc' => 'disetujui', 'status' => 'aktif', 'created_by' => $this->admin->id,
        ]);
        $mpasiLain = JadwalMonitoringMpasi::create([
            'posyandu_id' => $this->posyanduLain->id, 'jadwal_posyandu_id' => $sesiLain->id, 'status_acc' => 'disetujui',
            'dijadwalkan_oleh' => $this->admin->id, 'acc_oleh' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi',
            array_merge($this->payloadStore, ['jadwal_mpasi_id' => $mpasiLain->id]));

        $response->assertStatus(422);
        $this->assertStringContainsString('sesi jadwal MPASI ini', $response->json('message'));
        $this->assertDatabaseCount('evaluasi_mpasi_balitas', 0);
    }

    public function test_kader_tanpa_hak_di_posyandu_jadwal_mpasi_ditolak()
    {
        $sesiLain = JadwalPosyandu::create([
            'posyandu_id' => $this->posyanduLain->id, 'tanggal_sesi' => Carbon::today(),
            'status_acc' => 'disetujui', 'status' => 'aktif', 'created_by' => $this->admin->id,
        ]);
        $mpasiLain = JadwalMonitoringMpasi::create([
            'posyandu_id' => $this->posyanduLain->id, 'jadwal_posyandu_id' => $sesiLain->id, 'status_acc' => 'disetujui',
            'dijadwalkan_oleh' => $this->admin->id, 'acc_oleh' => $this->admin->id,
        ]);
        $this->checkIn($this->jadwal);

        $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi',
            array_merge($this->payloadStore, ['jadwal_mpasi_id' => $mpasiLain->id]))->assertStatus(403);
        $this->assertDatabaseCount('evaluasi_mpasi_balitas', 0);
    }

    public function test_evaluasi_ditolak_bila_balita_belum_check_in()
    {
        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore);

        $response->assertStatus(422);
        $this->assertStringContainsString('belum tercatat hadir', $response->json('message'));
    }

    public function test_evaluasi_ditolak_bila_balita_mangkir()
    {
        $this->checkIn($this->jadwal, ['status_pelayanan' => 'mangkir', 'jenis_kunjungan' => null]);

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore);

        $response->assertStatus(422);
        $this->assertStringContainsString('mangkir', $response->json('message'));
    }

    public function test_kader_tidak_bisa_membuat_evaluasi_bertanggal_lampau_walau_ada_kunjungan()
    {
        $sesiKemarin = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => Carbon::yesterday(),
            'status_acc' => 'disetujui', 'status' => 'selesai', 'created_by' => $this->admin->id,
        ]);
        $mpasiKemarin = JadwalMonitoringMpasi::create([
            'posyandu_id' => $this->posyandu->id, 'jadwal_posyandu_id' => $sesiKemarin->id, 'status_acc' => 'disetujui',
            'dijadwalkan_oleh' => $this->admin->id, 'acc_oleh' => $this->admin->id,
        ]);
        $this->checkIn($sesiKemarin, ['status_pelayanan' => 'selesai']);

        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi', array_merge($this->payloadStore, [
            'jadwal_mpasi_id' => $mpasiKemarin->id,
            'tanggal_monitoring' => Carbon::yesterday()->toDateString(),
        ]));

        $response->assertStatus(422);
        $this->assertStringContainsString('hari ini', $response->json('message'));
        $this->assertDatabaseCount('evaluasi_mpasi_balitas', 0);
    }

    public function test_evaluasi_sweeping_memakai_tanggal_kunjungan_rumah()
    {
        // Sesi kemarin, kunjungan rumah hari ini: evaluasi dicatat dengan tanggal kunjungan rumah.
        $sesiKemarin = JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => Carbon::yesterday(),
            'status_acc' => 'disetujui', 'status' => 'selesai', 'created_by' => $this->admin->id,
        ]);
        $mpasiKemarin = JadwalMonitoringMpasi::create([
            'posyandu_id' => $this->posyandu->id, 'jadwal_posyandu_id' => $sesiKemarin->id, 'status_acc' => 'disetujui',
            'dijadwalkan_oleh' => $this->admin->id, 'acc_oleh' => $this->admin->id,
        ]);
        $this->checkIn($sesiKemarin, ['tgl_kunjungan' => Carbon::today()->toDateString(), 'jenis_kunjungan' => 'kunjungan_rumah', 'status_pelayanan' => 'antri_meja_5', 'kader_pengukur_id' => $this->kader->id]);

        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/monitoring-mpasi', array_merge($this->payloadStore, [
            'jadwal_mpasi_id' => $mpasiKemarin->id,
        ]))->assertStatus(201);
    }

    public function test_tanggal_monitoring_tidak_bisa_diubah_lewat_update()
    {
        $this->checkIn($this->jadwal);
        $evaluasi = EvaluasiMpasiBalita::create(array_merge($this->payloadStore, ['created_by' => $this->kader->id]));

        // Kader memindahkan evaluasi hari ini ke tanggal lampau (menjadi riwayat terkunci).
        $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/monitoring-mpasi/' . $evaluasi->id, [
            'tanggal_monitoring' => Carbon::yesterday()->toDateString(),
        ])->assertStatus(422)->assertJsonValidationErrors(['tanggal_monitoring']);

        // Ahli gizi memindahkan riwayat ke hari ini (membuka kunci untuk kader).
        $riwayat = EvaluasiMpasiBalita::create(array_merge($this->payloadStore, [
            'tanggal_monitoring' => Carbon::today()->subMonths(4)->toDateString(),
            'created_by' => $this->kader->id,
        ]));
        $this->actingAs($this->koordinator_gizi, 'sanctum')->putJson('/api/v1/monitoring-mpasi/' . $riwayat->id, [
            'tanggal_monitoring' => Carbon::today()->toDateString(),
        ])->assertStatus(422)->assertJsonValidationErrors(['tanggal_monitoring']);

        $this->assertEquals(Carbon::today()->toDateString(), $evaluasi->fresh()->tanggal_monitoring->toDateString());
        $this->assertEquals(Carbon::today()->subMonths(4)->toDateString(), $riwayat->fresh()->tanggal_monitoring->toDateString());
    }

    public function test_tombol_revisi_hari_ini_hanya_untuk_petugas_gizi_yang_bertugas()
    {
        // Sebelumnya semua petugas gizi mendapat can_edit/can_delete untuk evaluasi hari ini,
        // padahal yang tidak bertugas ditolak 403 saat menyimpan.
        $this->checkIn($this->jadwal);
        EvaluasiMpasiBalita::create(array_merge($this->payloadStore, ['created_by' => $this->kader->id]));

        $flags = fn (User $u) => $this->actingAs($u, 'sanctum')
            ->getJson('/api/v1/monitoring-mpasi/balita/' . $this->balita->id)->json('data.0');

        $this->assertTrue($flags($this->petugas_gizi_assigned)['can_edit']);
        $this->assertTrue($flags($this->petugas_gizi_assigned)['can_delete']);
        $this->assertFalse($flags($this->petugas_gizi_unassigned)['can_edit']);
        $this->assertFalse($flags($this->petugas_gizi_unassigned)['can_delete']);
        $this->assertTrue($flags($this->koordinator_gizi)['can_edit']);
    }

    public function test_jumlah_query_daftar_evaluasi_tidak_bertambah_per_baris()
    {
        // BE1#12: accessor & hak edit dulu me-lazy-load per baris (6 evaluasi: 22 query petugas gizi).
        $hitungQuery = function (int $jumlahEvaluasi): int {
            $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => now()->subMonths(22)->toDateString()]);
            foreach (range(1, $jumlahEvaluasi) as $i) {
                $sesi = JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => now()->subMonths($i * 3)->subDays($jumlahEvaluasi)->toDateString(), 'status_acc' => 'disetujui', 'status' => 'selesai', 'created_by' => $this->admin->id]);
                $jm = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $sesi->id, 'status_acc' => 'disetujui']);
                $jm->petugas()->attach($this->petugas_gizi_assigned->id);
                EvaluasiMpasiBalita::create(['balita_id' => $balita->id, 'jadwal_mpasi_id' => $jm->id, 'tanggal_monitoring' => $sesi->tanggal_sesi]);
            }
            \Illuminate\Support\Facades\DB::flushQueryLog();
            \Illuminate\Support\Facades\DB::enableQueryLog();
            $this->actingAs($this->petugas_gizi_assigned, 'sanctum')->getJson('/api/v1/monitoring-mpasi/balita/' . $balita->id)->assertOk();
            $jumlah = count(\Illuminate\Support\Facades\DB::getQueryLog());
            \Illuminate\Support\Facades\DB::disableQueryLog();

            return $jumlah;
        };

        $this->assertSame($hitungQuery(2), $hitungQuery(6));
    }

    public function test_gagal_simpan_jika_sudah_ada_evaluasi_triwulan_ini()
    {
        EvaluasiMpasiBalita::create(array_merge($this->payloadStore, ['created_by' => $this->kader->id]));

        // Coba simpan lagi di kuartal yang sama (hari yang sama)
        $response = $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/monitoring-mpasi', $this->payloadStore);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['tanggal_monitoring']);
    }
}
