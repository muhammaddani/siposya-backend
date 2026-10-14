<?php

namespace Tests\Unit\Services\System;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\Kehamilan;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Services\System\SasaranGraduationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SasaranGraduationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $this->nagari->id]);
        $this->service = new SasaranGraduationService();
    }

    public function test_meluluskan_balita_yang_sudah_60_bulan_pada_awal_bulan_ini()
    {
        // Genap 60 bulan tepat pada tanggal 1 bulan ini: sudah bukan sasaran bulan ini (sama dengan S dashboard).
        $lulus = Balita::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tgl_lahir' => Carbon::now()->startOfMonth()->subMonths(60)->format('Y-m-d'),
        ]);

        $this->service->executeGraduation();

        $this->assertSoftDeleted('balitas', ['id' => $lulus->id]);
    }

    public function test_tidak_meluluskan_balita_yang_genap_60_bulan_di_tengah_bulan_ini()
    {
        // Masih dihitung sasaran (S) bulan ini; baru lulus awal bulan depan agar administrasi bulan ini bisa ditutup.
        $masihSasaran = Balita::factory()->create([
            'posyandu_id' => $this->posyandu->id,
            'tgl_lahir' => Carbon::now()->startOfMonth()->subMonths(60)->addDay()->format('Y-m-d'),
        ]);

        $this->service->executeGraduation();

        $this->assertDatabaseHas('balitas', ['id' => $masihSasaran->id, 'deleted_at' => null]);
    }

    public function test_auto_close_kehamilan_overdue_more_than_12_months()
    {
        $ibuHamil = IbuHamil::factory()->create([
            'posyandu_id' => $this->posyandu->id,
        ]);
        
        $hphtOverdue = Carbon::now()->subMonths(12)->startOfDay()->subDay();
        $kehamilanOverdue = Kehamilan::create([
            'ibu_hamil_id' => $ibuHamil->id,
            'hpht' => $hphtOverdue->format('Y-m-d'),
            'status' => 'aktif',
            'kehamilan_ke' => 2
        ]);

        $this->service->executeGraduation();

        // Hasil kehamilan tidak diketahui: bukan 'selesai' (persalinan), sehingga tidak masuk sasaran nifas.
        // tanggal_selesai = tanggal sistem menutup, bukan estimasi persalinan.
        $kehamilanOverdue->refresh();
        $this->assertSame('lost_to_follow_up', $kehamilanOverdue->status);
        $this->assertSame(Carbon::today()->format('Y-m-d'), $kehamilanOverdue->tanggal_selesai->format('Y-m-d'));
    }

    public function test_negative_case_tidak_menutup_kehamilan_di_bawah_12_bulan()
    {
        $ibuHamil = IbuHamil::factory()->create([
            'posyandu_id' => $this->posyandu->id,
        ]);
        
        $kehamilanActive = Kehamilan::create([
            'ibu_hamil_id' => $ibuHamil->id,
            'hpht' => Carbon::now()->subMonths(11)->format('Y-m-d'),
            'status' => 'aktif',
            'kehamilan_ke' => 1
        ]);

        $this->service->executeGraduation();

        $this->assertDatabaseHas('kehamilans', [
            'id' => $kehamilanActive->id,
            'status' => 'aktif'
        ]);
    }
}
