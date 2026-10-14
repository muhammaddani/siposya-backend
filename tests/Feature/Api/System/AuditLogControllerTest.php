<?php

namespace Tests\Feature\Api\System;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;
use Carbon\Carbon;

class AuditLogControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['role' => 'admin', 'nama_lengkap' => 'Super Admin']);
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->nakes = User::factory()->create(['role' => 'nakes']);
        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->petugas_gizi = User::factory()->create(['role' => 'petugas_gizi']);
        $this->kepala_puskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);
        $this->koordinator_imunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $this->koordinator_gizi = User::factory()->create(['role' => 'koordinator_gizi']);
        
        // Buat data mock SEBELUM membersihkan log
        $this->nagari = \App\Models\Nagari::factory()->create();
        $this->posyanduMock = \App\Models\Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);
        $this->balitaMock = \App\Models\Balita::factory()->create(['posyandu_id' => $this->posyanduMock->id]);
        
        // Bersihkan SEMUA log yang terbuat secara otomatis dari factory di atas
        // Gunakan delete() alih-alih truncate() karena truncate() tidak aman di dalam transaksi SQLite
        \Spatie\Activitylog\Models\Activity::query()->delete();
        
        // SETELAH INI, HANYA ADA 3 LOG EKSPLISIT
        // Log 1: Dibuat hari ini oleh admin, update user
        activity('user')
            ->performedOn($this->bidan)
            ->causedBy($this->admin)
            ->withProperties(['old' => ['nama' => 'Bidan A'], 'attributes' => ['nama' => 'Bidan B']])
            ->log('User updated');
            
        // Log 2: Dibuat kemarin oleh kader, create balita
        $this->travelTo(Carbon::yesterday());
        activity('balita')
            ->performedOn($this->balitaMock)
            ->causedBy($this->kader)
            ->tap(function($activity) { $activity->event = 'created'; })
            ->log('Balita created');
        
        // Log 3: Dibuat 2 hari yang lalu oleh bidan, delete posyandu
        $this->travelTo(Carbon::now()->subDays(1)); // Because we are already in yesterday, subDays(1) from yesterday is 2 days ago
        activity('posyandu')
            ->performedOn($this->posyanduMock)
            ->causedBy($this->bidan)
            ->tap(function($activity) { $activity->event = 'deleted'; })
            ->log('Posyandu deleted');
            
        // Kembali ke waktu sekarang
        $this->travelBack();
    }

    public function test_admin_bisa_akses_audit_log_tanpa_filter()
    {
        $response = $this->actingAs($this->admin, 'sanctum')->getJson('/api/v1/audit-log');

        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('pagination.total', 3);
    }

    public function test_semua_role_selain_admin_gagal_akses_audit_log()
    {
        $roles = [
            $this->kader,
            $this->nakes,
            $this->bidan,
            $this->petugas_gizi,
            $this->kepala_puskesmas,
            $this->koordinator_imunisasi,
            $this->koordinator_gizi
        ];
        
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/audit-log');
            $response->assertStatus(403);
        }
    }
    
    public function test_admin_bisa_filter_berdasarkan_keyword()
    {
        $response = $this->actingAs($this->admin, 'sanctum')->getJson('/api/v1/audit-log?keyword=Bidan B');
        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonCount(1, 'data'); // Hanya Log 1
    }
    
    public function test_admin_bisa_filter_berdasarkan_tanggal_start_dan_end()
    {
        // Hanya cari data hari ini -> Harus mengembalikan tepat 1 data (Log 1)
        $todayDate = Carbon::today()->format('Y-m-d');
        
        $response = $this->actingAs($this->admin, 'sanctum')->getJson("/api/v1/audit-log?date_from={$todayDate}&date_to={$todayDate}");
        $response->assertStatus(200)
                 ->assertJsonPath('pagination.total', 1)
                 ->assertJsonPath('data.0.aksi', 'User updated');
    }
    
    public function test_admin_bisa_filter_berdasarkan_causer_id()
    {
        // Filter berdasarkan pembuat log (Kader) -> Log 2
        $response = $this->actingAs($this->admin, 'sanctum')->getJson("/api/v1/audit-log?causer_id={$this->kader->id}");
        $response->assertStatus(200)
                 ->assertJsonPath('pagination.total', 1)
                 ->assertJsonPath('data.0.aksi', 'Balita created');
    }
    
    public function test_pelaku_yang_akunnya_dihapus_tetap_teratribusi()
    {
        // BE2#8: relasi causer tanpa withTrashed membuat pelaku tampil 'Sistem / Tidak Diketahui'.
        $this->kader->delete();

        $response = $this->actingAs($this->admin, 'sanctum')->getJson("/api/v1/audit-log?causer_id={$this->kader->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('data.0.causer_id', $this->kader->id)
                 ->assertJsonPath('data.0.pelaku', $this->kader->nama_lengkap . ' [Akun Dihapus]')
                 ->assertJsonPath('data.0.role_pelaku', 'kader');
    }

    public function test_admin_bisa_filter_berdasarkan_subject_type()
    {
        // Subject Type = balita -> Log 2
        $response = $this->actingAs($this->admin, 'sanctum')->getJson("/api/v1/audit-log?subject_type=balita");
        $response->assertStatus(200)
                 ->assertJsonPath('pagination.total', 1)
                 ->assertJsonPath('data.0.aksi', 'Balita created');
    }
    
    public function test_admin_bisa_filter_berdasarkan_event()
    {
        // Event = deleted -> Log 3
        $response = $this->actingAs($this->admin, 'sanctum')->getJson("/api/v1/audit-log?event=deleted");
        $response->assertStatus(200)
                 ->assertJsonPath('pagination.total', 1)
                 ->assertJsonPath('data.0.aksi', 'Posyandu deleted');
    }
    
    public function test_filter_all_mengembalikan_semua_data()
    {
        // Filter 'all' harus diabaikan dan mengembalikan semuanya
        $response = $this->actingAs($this->admin, 'sanctum')->getJson("/api/v1/audit-log?causer_id=all&subject_type=all&event=all");
        $response->assertStatus(200)
                 ->assertJsonPath('pagination.total', 3);
    }

    public function test_filter_gabungan_spesifik_menghasilkan_data_tepat()
    {
        // Kombinasi: dibuat oleh Kader + event created + subject balita
        $response = $this->actingAs($this->admin, 'sanctum')->getJson("/api/v1/audit-log?causer_id={$this->kader->id}&event=created&subject_type=balita");
        $response->assertStatus(200)
                 ->assertJsonPath('pagination.total', 1);
                 
        // Kombinasi tidak cocok
        $responseFail = $this->actingAs($this->admin, 'sanctum')->getJson("/api/v1/audit-log?causer_id={$this->admin->id}&event=deleted");
        $responseFail->assertStatus(200)
                     ->assertJsonPath('pagination.total', 0);
    }
}
