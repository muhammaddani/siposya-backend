<?php

namespace Tests\Feature\Api;

use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->nagari = Nagari::factory()->create();
        $this->posyandu1 = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);
        $this->posyandu2 = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->nakes = User::factory()->create(['role' => 'nakes']);
        
        $this->petugas_gizi = User::factory()->create(['role' => 'petugas_gizi']);
        $this->kepalaPuskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);
        $this->koordinator_imunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $this->koordinator_gizi = User::factory()->create(['role' => 'koordinator_gizi']);

        $this->bidanLokal = User::factory()->create(['role' => 'bidan']);
        $this->bidanLokal->posyandus()->attach($this->posyandu1->id);

        $this->bidanMulti = User::factory()->create(['role' => 'bidan']);
        $this->bidanMulti->posyandus()->attach([$this->posyandu1->id, $this->posyandu2->id]);
    }

    // --- 1. UJI SEMUA ROLE YANG DILARANG (403) --- //
    public function test_nama_file_mengikuti_nomor_format_resmi_dan_header_terbaca_lintas_origin()
    {
        // Penomoran resmi = route/FE (keputusan pengguna). Sebelumnya route format-3/4/5 menghasilkan
        // file Format4/5/3, dan Content-Disposition tidak di-expose sehingga FE tidak bisa membacanya.
        $this->posyandu1->update(['nama_posyandu' => 'Posyandu Melati']);
        $harapan = [
            'format-1-balita-identitas' => 'ePPGBM_Format1_BalitaIdentitas_posyandu_melati_2026-09.xlsx',
            'format-2-balita-ukur' => 'ePPGBM_Format2_BalitaUkur_posyandu_melati_2026-09.xlsx',
            'format-3-balita-mpasi' => 'ePPGBM_Format3_BalitaMPASI_posyandu_melati_2026-09.xlsx',
            'format-4-bumil-identitas' => 'ePPGBM_Format4_BumilIdentitas_posyandu_melati_2026-09.xlsx',
            'format-5-bumil-anc' => 'ePPGBM_Format5_BumilANC_posyandu_melati_2026-09.xlsx',
            'format-6-nifas' => 'ePPGBM_Format6_IbuNifasPNC_posyandu_melati_2026-09.xlsx',
        ];
        foreach ($harapan as $route => $namaFile) {
            $response = $this->actingAs($this->kepalaPuskesmas, 'sanctum')
                ->withHeaders(['Origin' => 'https://siposia-silk.vercel.app']) // pola *.vercel.app di config/cors.php
                ->get("/api/v1/export/eppgbm/{$route}?bulan=9&tahun=2026&posyandu_id={$this->posyandu1->id}");
            $response->assertStatus(200);
            $this->assertStringContainsString($namaFile, $response->headers->get('Content-Disposition'), $route);
            $this->assertStringContainsString('Content-Disposition', (string) $response->headers->get('Access-Control-Expose-Headers'), $route);
        }
    }

    public function test_semua_role_terlarang_gagal_ekspor_format()
    {
        $roles = [$this->admin, $this->kader, $this->nakes];
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/export/eppgbm/format-1-balita-identitas');
            $response->assertStatus(403);
        }
    }

    // --- 2. UJI SEMUA ROLE GLOBAL YANG DIIZINKAN (WAJIB PAKAI POSYANDU_ID) --- //
    public function test_semua_role_global_sukses_ekspor_dengan_posyandu_id()
    {
        $roles = [
            $this->kepalaPuskesmas, 
            $this->petugas_gizi, 
            $this->koordinator_imunisasi, 
            $this->koordinator_gizi
        ];
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/export/eppgbm/format-1-balita-identitas?posyandu_id=' . $this->posyandu1->id);
            $response->assertStatus(200);
        }
    }

    public function test_semua_role_global_gagal_ekspor_tanpa_posyandu_id()
    {
        $roles = [
            $this->kepalaPuskesmas, 
            $this->petugas_gizi, 
            $this->koordinator_imunisasi, 
            $this->koordinator_gizi
        ];
        foreach ($roles as $roleUser) {
            $response = $this->actingAs($roleUser, 'sanctum')->getJson('/api/v1/export/eppgbm/format-5-bumil-anc');
            $response->assertStatus(422); // Harus milih posyandu
        }
    }

    // --- 3. UJI BIDAN LOKAL (1 POSYANDU) --- //
    public function test_bidan_lokal_sukses_ekspor_tanpa_posyandu_id()
    {
        $response = $this->actingAs($this->bidanLokal, 'sanctum')->getJson('/api/v1/export/eppgbm/format-2-balita-ukur');
        $response->assertStatus(200);
    }

    public function test_bidan_lokal_gagal_ekspor_posyandu_lain()
    {
        $response = $this->actingAs($this->bidanLokal, 'sanctum')->getJson('/api/v1/export/eppgbm/format-4-bumil-identitas?posyandu_id=' . $this->posyandu2->id);
        $response->assertStatus(403);
    }

    // --- 4. UJI BIDAN MULTI (2+ POSYANDU) --- //
    public function test_bidan_multi_gagal_ekspor_tanpa_posyandu_id()
    {
        $response = $this->actingAs($this->bidanMulti, 'sanctum')->getJson('/api/v1/export/eppgbm/format-3-balita-mpasi');
        $response->assertStatus(422);
    }

    public function test_bidan_multi_sukses_ekspor_dengan_posyandu_id()
    {
        $response = $this->actingAs($this->bidanMulti, 'sanctum')->getJson('/api/v1/export/eppgbm/format-6-nifas?posyandu_id=' . $this->posyandu2->id);
        $response->assertStatus(200);
    }
}
