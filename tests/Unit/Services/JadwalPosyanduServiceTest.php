<?php

namespace Tests\Unit\Services;

use App\Models\JadwalPosyandu;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\JadwalPosyanduService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalPosyanduServiceTest extends TestCase
{
    use RefreshDatabase;

    protected JadwalPosyanduService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new JadwalPosyanduService();
    }

    public function test_check_batas_tahun_melempar_exception_jika_lebih_dari_tahun_depan()
    {
        $tahunLewat = Carbon::now()->addYears(2);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Batas maksimal adalah tahun depan');

        $this->service->checkBatasTahun($tahunLewat);
    }

    public function test_check_batas_tahun_lolos_jika_tahun_ini_atau_tahun_depan()
    {
        $tahunDepan = Carbon::now()->addYear()->startOfYear();

        // Tidak melempar exception
        $this->service->checkBatasTahun($tahunDepan);
        $this->assertTrue(true);
    }

    public function test_check_jadwal_bulanan_melempar_exception_jika_posyandu_sudah_ada_jadwal()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $tanggal = Carbon::now()->addDays(5);
        JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => $tanggal->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('sudah memiliki jadwal di bulan ini yang sedang MENUNGGU PERSETUJUAN');

        $this->service->checkJadwalBulanan($posyandu->id, $tanggal);
    }

    public function test_check_bentrok_petugas_melempar_exception_jika_petugas_bertugas_di_posyandu_lain()
    {
        $nagari = Nagari::factory()->create();
        $posyandu1 = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $posyandu2 = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $petugas = User::factory()->create(['role' => 'nakes', 'nama_lengkap' => 'Bidan Nina']);
        $tanggal = Carbon::now()->addDays(7);

        $jadwal1 = JadwalPosyandu::create([
            'posyandu_id' => $posyandu1->id,
            'tanggal_sesi' => $tanggal->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);
        $jadwal1->petugas()->attach($petugas->id);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('sudah memiliki jadwal di posyandu lain pada tanggal tersebut');

        $this->service->checkBentrokPetugas([$petugas->id], $tanggal);
    }

    public function test_get_jadwal_posyandu_nakes_hanya_melihat_jadwal_disetujui_dan_ditugaskan()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $nakesAssigned = User::factory()->create(['role' => 'nakes']);

        // Jadwal 1: Disetujui & ditugaskan
        $jadwal1 = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);
        $jadwal1->petugas()->attach($nakesAssigned->id);

        // Jadwal 2: Menunggu & ditugaskan (draft belum disetujui)
        $jadwal2 = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::now()->addDays(12)->format('Y-m-d'),
            'status_acc' => 'menunggu',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);
        $jadwal2->petugas()->attach($nakesAssigned->id);

        $list = $this->service->getJadwalPosyandu($nakesAssigned);

        $this->assertCount(1, $list);
        $this->assertEquals($jadwal1->id, $list->first()->id);
    }
}
