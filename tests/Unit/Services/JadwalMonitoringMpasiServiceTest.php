<?php

namespace Tests\Unit\Services;

use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\JadwalMonitoringMpasiService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalMonitoringMpasiServiceTest extends TestCase
{
    use RefreshDatabase;

    protected JadwalMonitoringMpasiService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new JadwalMonitoringMpasiService();
    }

    public function test_store_jadwal_gagal_jika_jadwal_posyandu_sudah_selesai()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $jadwalPosyandu = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'selesai',
            'created_by' => 1,
        ]);

        $koorGizi = User::factory()->create(['role' => 'koordinator_gizi']);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(422);
        $this->expectExceptionMessage('Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang sudah aktif atau selesai.');

        $this->service->storeJadwal([
            'jadwal_posyandu_id' => $jadwalPosyandu->id,
        ], [], $koorGizi);
    }

    public function test_store_jadwal_gagal_jika_tanggal_sudah_lewat()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $jadwalPosyandu = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::now()->subDays(2)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);

        $koorGizi = User::factory()->create(['role' => 'koordinator_gizi']);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(422);
        $this->expectExceptionMessage('Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang tanggalnya sudah lewat.');

        $this->service->storeJadwal([
            'jadwal_posyandu_id' => $jadwalPosyandu->id,
        ], [], $koorGizi);
    }

    public function test_store_jadwal_gagal_jika_sudah_ada_di_triwulan_yang_sama()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $jadwalPosyandu1 = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);

        $jadwalPosyandu2 = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::now()->addDays(15)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);

        $koorGizi = User::factory()->create(['role' => 'koordinator_gizi']);

        // Jadwal MPASI 1
        JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $jadwalPosyandu1->id,
            'status_acc' => 'menunggu',
            'dijadwalkan_oleh' => $koorGizi->id,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(422);
        $this->expectExceptionMessage('sudah memiliki jadwal MPASI di Triwulan');

        $this->service->storeJadwal([
            'jadwal_posyandu_id' => $jadwalPosyandu2->id,
        ], [], $koorGizi);
    }

    public function test_update_jadwal_gagal_jika_sudah_disetujui()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $jadwalPosyandu = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'status_acc' => 'disetujui',
            'status' => 'terjadwal',
            'created_by' => 1,
        ]);

        $koorGizi = User::factory()->create(['role' => 'koordinator_gizi']);

        $jadwalMpasi = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $jadwalPosyandu->id,
            'status_acc' => 'disetujui',
            'dijadwalkan_oleh' => $koorGizi->id,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Tidak dapat mengubah jadwal MPASI yang telah disetujui.');

        $this->service->updateJadwal($jadwalMpasi, [], $koorGizi);
    }
}
