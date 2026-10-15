<?php

namespace Tests\Feature\Api;

use App\Models\Balita;
use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Audit ulang 2026-10-15, kelompok 1: akses & keamanan (A1-A6, D7, D8). */
class AksesKeamananTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => Nagari::factory()->create()->id]);
        $this->kader = User::factory()->create(['role' => 'kader', 'nip' => '19870101', 'no_hp' => '081299', 'alamat_lengkap' => 'Rumah Kader']);
        $this->kader->posyandus()->attach($this->posyandu->id);
        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu->id);
    }

    public function test_detail_sasaran_dan_kunjungan_tidak_membocorkan_data_pribadi_petugas()
    {
        // A1: dulu objek user lengkap (nip, no_hp, alamat, username) ikut terkirim.
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'created_by' => $this->kader->id]);
        $jadwal = JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => Carbon::today(), 'status_acc' => 'disetujui', 'status' => 'aktif']);
        $kunjungan = KunjunganBalita::create([
            'jadwal_posyandu_id' => $jadwal->id, 'balita_id' => $balita->id, 'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_3', 'jenis_kunjungan' => 'posyandu',
            'kader_pendaftaran_id' => $this->kader->id, 'kader_pengukur_id' => $this->kader->id,
        ]);

        foreach (["/api/v1/sasaran/balita/{$balita->id}", "/api/v1/kunjungan/balita/{$kunjungan->id}"] as $url) {
            $json = json_encode($this->actingAs($this->bidan, 'sanctum')->getJson($url)->assertOk()->json());
            $this->assertStringContainsString($this->kader->nama_lengkap, $json, $url);
            foreach (['19870101', '081299', 'Rumah Kader', $this->kader->username] as $rahasia) {
                $this->assertStringNotContainsString($rahasia, $json, "{$url} membocorkan {$rahasia}");
            }
        }
    }

    public function test_lockout_login_per_ip_klien_asli_di_balik_proxy_lokal()
    {
        // A2: di balik agen ngrok semua request dari 127.0.0.1; IP klien dibaca dari X-Forwarded-For.
        $korban = User::factory()->create(['username' => 'bidan_korban', 'password' => 'rahasia123']);
        for ($i = 0; $i < 5; $i++) {
            $this->withHeader('X-Forwarded-For', '203.0.113.9')
                ->postJson('/api/v1/auth/login', ['username' => 'bidan_korban', 'password' => 'salah'])->assertStatus(401);
        }
        $this->withHeader('X-Forwarded-For', '203.0.113.9')
            ->postJson('/api/v1/auth/login', ['username' => 'bidan_korban', 'password' => 'rahasia123'])->assertStatus(429);

        // Pemilik akun dari IP lain tetap bisa masuk.
        $this->withHeader('X-Forwarded-For', '198.51.100.7')
            ->postJson('/api/v1/auth/login', ['username' => 'bidan_korban', 'password' => 'rahasia123'])->assertOk();
    }

    public function test_petugas_jadwal_harus_sesuai_peran_dan_akun_aktif()
    {
        // A3: koordinator gizi dulu bisa memasang nakes sebagai petugas MPASI (memberi hak tulis kunjungan).
        $koorImunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $koorGizi = User::factory()->create(['role' => 'koordinator_gizi']);
        $nakes = User::factory()->create(['role' => 'nakes']);
        $gizi = User::factory()->create(['role' => 'petugas_gizi']);
        $giziTerhapus = User::factory()->create(['role' => 'petugas_gizi']);
        $giziTerhapus->delete();
        $tanggal = $this->tanggalTriwulanBerikutnya(5);

        $this->actingAs($koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', ['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => $tanggal, 'petugas' => [$gizi->id]])
            ->assertStatus(422)->assertJsonValidationErrors(['petugas.0']);
        $jadwalId = $this->actingAs($koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', ['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => $tanggal, 'petugas' => [$nakes->id]])
            ->assertStatus(201)->json('data.id');

        $this->actingAs($koorGizi, 'sanctum')->postJson('/api/v1/jadwal-mpasi', ['jadwal_posyandu_id' => $jadwalId, 'petugas' => [$nakes->id]])
            ->assertStatus(422)->assertJsonValidationErrors(['petugas.0']);
        $this->actingAs($koorGizi, 'sanctum')->postJson('/api/v1/jadwal-mpasi', ['jadwal_posyandu_id' => $jadwalId, 'petugas' => [$giziTerhapus->id]])
            ->assertStatus(422)->assertJsonValidationErrors(['petugas.0']);
        $this->actingAs($koorGizi, 'sanctum')->postJson('/api/v1/jadwal-mpasi', ['jadwal_posyandu_id' => $jadwalId, 'petugas' => [$gizi->id]])
            ->assertStatus(201);
    }

    public function test_simpan_profil_nakes_tetap_membawa_posyandu_penugasan()
    {
        // A4: dulu respons membawa posyandus kosong (pivot), sehingga widget sesi FE "Belum Ada Penugasan".
        $nakes = User::factory()->create(['role' => 'nakes', 'jenis_kelamin' => 'P']);
        $jadwal = JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => Carbon::today(), 'status_acc' => 'disetujui', 'status' => 'terjadwal']);
        $jadwal->petugas()->attach($nakes->id);

        $this->actingAs($nakes, 'sanctum')->putJson('/api/v1/auth/profile', ['nama_lengkap' => 'Nakes Baru', 'username' => $nakes->username, 'jenis_kelamin' => 'P'])
            ->assertOk()->assertJsonPath('data.posyandus.0.id', $this->posyandu->id);
    }

    public function test_username_akun_terhapus_ditolak_422_bukan_500()
    {
        // A5: validasi profil dulu mengabaikan akun terhapus, padahal index unik ikut menghitungnya.
        $lama = User::factory()->create(['username' => 'kader_lama']);
        $lama->delete();

        $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/auth/profile', ['nama_lengkap' => 'Kader', 'username' => 'kader_lama', 'jenis_kelamin' => 'P'])
            ->assertStatus(422)->assertJsonValidationErrors(['username']);
    }

    public function test_parameter_non_numerik_tidak_500()
    {
        // A6 & D7: dulu TypeError/QueryException -> 500.
        $kepala = User::factory()->create(['role' => 'kepala_puskesmas']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/sasaran/balita/abc')->assertNotFound()->assertJsonPath('message', 'Data tidak ditemukan.');
        $this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/antrean/hari-ini?posyandu_id=abc')->assertOk();
        $this->actingAs($admin, 'sanctum')->getJson('/api/v1/master/user?posyandu_id=abc')->assertOk();
        $this->actingAs($kepala, 'sanctum')->getJson('/api/v1/dashboard/kinerja-posyandu?posyandu_id=abc')->assertStatus(422);
        $this->actingAs($kepala, 'sanctum')->get("/api/v1/export/eppgbm/format-1-balita-identitas?bulan=&posyandu_id={$this->posyandu->id}")->assertOk();
        $this->actingAs($kepala, 'sanctum')->getJson("/api/v1/export/eppgbm/format-1-balita-identitas?bulan=13&posyandu_id={$this->posyandu->id}")->assertStatus(422);
    }

    public function test_posyandu_dengan_jadwal_mendatang_tidak_bisa_dihapus_dan_posyandu_terhapus_tidak_bisa_dipakai()
    {
        // D8
        $admin = User::factory()->create(['role' => 'admin']);
        $koorImunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $kosong = Posyandu::factory()->create(['nagari_id' => $this->posyandu->nagari_id]);
        JadwalPosyandu::create(['posyandu_id' => $kosong->id, 'tanggal_sesi' => Carbon::today()->addDays(10), 'status_acc' => 'disetujui', 'status' => 'terjadwal']);

        $this->actingAs($admin, 'sanctum')->deleteJson("/api/v1/master/posyandu/{$kosong->id}")
            ->assertStatus(422)->assertJsonPath('message', 'Gagal menghapus. Posyandu ini masih memiliki jadwal yang belum berlangsung. Hapus atau pindahkan jadwalnya terlebih dahulu.');

        $terhapus = Posyandu::factory()->create(['nagari_id' => $this->posyandu->nagari_id]);
        $terhapus->delete();
        $this->actingAs($koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', ['posyandu_id' => $terhapus->id, 'tanggal_sesi' => $this->tanggalTriwulanBerikutnya(7), 'petugas' => []])
            ->assertStatus(422)->assertJsonValidationErrors(['posyandu_id']);
    }
}
