<?php

namespace Tests\Unit\Services;

use App\Models\Balita;
use App\Models\EvaluasiMpasiBalita;
use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\EvaluasiMpasiBalitaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class EvaluasiMpasiBalitaServiceTest extends TestCase
{
    use RefreshDatabase;

    protected EvaluasiMpasiBalitaService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new EvaluasiMpasiBalitaService();
    }

    public function test_store_evaluasi_live_session_hanya_boleh_kader()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $balita = Balita::factory()->create(['posyandu_id' => $posyandu->id]);

        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::today(),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
            'created_by' => 1,
        ]);
        // Evaluasi terikat pada jadwal MPASI sesi tempat balita berkunjung.
        $jadwalMpasi = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $jadwal->id, 'status_acc' => 'disetujui']);

        KunjunganBalita::create([
            'jadwal_posyandu_id' => $jadwal->id,
            'balita_id' => $balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_5', // evaluasi dicatat di Langkah 5
            'jenis_kunjungan' => 'posyandu',
        ]);

        $kader = User::factory()->create(['role' => 'kader']);
        $bidan = User::factory()->create(['role' => 'bidan']);

        $payload = [
            'balita_id' => $balita->id,
            'jadwal_mpasi_id' => $jadwalMpasi->id,
            'tanggal_monitoring' => Carbon::today()->format('Y-m-d'),
            'asi' => true,
        ];

        // Bidan ditolak 403 saat sesi posyandu live
        try {
            $this->service->storeEvaluasi($payload, $bidan);
            $this->fail('Bidan seharusnya ditolak 403 saat sesi posyandu live');
        } catch (HttpException $e) {
            $this->assertEquals(403, $e->getStatusCode());
            $this->assertStringContainsString('hanya boleh diisi oleh Kader', $e->getMessage());
        }

        // Kader berhasil
        $evaluasi = $this->service->storeEvaluasi($payload, $kader);
        $this->assertInstanceOf(EvaluasiMpasiBalita::class, $evaluasi);
        $this->assertEquals($kader->id, $evaluasi->created_by);
    }

    public function test_store_evaluasi_sweeping_boleh_bidan_tetapi_tolak_ahli_gizi()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $balita = Balita::factory()->create(['posyandu_id' => $posyandu->id]);

        $jadwal = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::today(),
            'status_acc' => 'disetujui',
            'status' => 'aktif',
            'created_by' => 1,
        ]);
        // Evaluasi terikat pada jadwal MPASI sesi tempat balita berkunjung.
        $jadwalMpasi = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $jadwal->id, 'status_acc' => 'disetujui']);

        KunjunganBalita::create([
            'jadwal_posyandu_id' => $jadwal->id,
            'balita_id' => $balita->id,
            'tgl_kunjungan' => Carbon::today(),
            'status_pelayanan' => 'antri_meja_2',
            'jenis_kunjungan' => 'kunjungan_rumah', // SWEEPING
            'kader_pengukur_id' => User::factory()->create(['role' => 'kader'])->id, // sudah diukur (Langkah 2)
        ]);

        $bidan = User::factory()->create(['role' => 'bidan']);
        $petugasGizi = User::factory()->create(['role' => 'petugas_gizi']);

        $payload = [
            'balita_id' => $balita->id,
            'jadwal_mpasi_id' => $jadwalMpasi->id,
            'tanggal_monitoring' => Carbon::today()->format('Y-m-d'),
            'asi' => true,
        ];

        // Petugas gizi tetap ditolak saat sweeping
        try {
            $this->service->storeEvaluasi($payload, $petugasGizi);
            $this->fail('Petugas gizi seharusnya ditolak 403 saat sweeping');
        } catch (HttpException $e) {
            $this->assertEquals(403, $e->getStatusCode());
            $this->assertStringContainsString('Kader, Bidan, atau Nakes', $e->getMessage());
        }

        // Bidan berhasil saat sweeping
        $evaluasi = $this->service->storeEvaluasi($payload, $bidan);
        $this->assertInstanceOf(EvaluasiMpasiBalita::class, $evaluasi);
    }

    public function test_revisi_evaluasi_lampau_hanya_boleh_petugas_gizi_yang_ditugaskan()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $balita = Balita::factory()->create(['posyandu_id' => $posyandu->id]);

        $petugasAssigned = User::factory()->create(['role' => 'petugas_gizi']);
        $petugasUnassigned = User::factory()->create(['role' => 'petugas_gizi']);
        $kader = User::factory()->create(['role' => 'kader']);

        $jadwalPosyandu = JadwalPosyandu::create([
            'posyandu_id' => $posyandu->id,
            'tanggal_sesi' => Carbon::yesterday(),
            'status_acc' => 'disetujui',
            'status' => 'selesai',
            'created_by' => 1,
        ]);

        $jadwalMpasi = JadwalMonitoringMpasi::create([
            'jadwal_posyandu_id' => $jadwalPosyandu->id,
            'status_acc' => 'disetujui',
            'created_by' => 1,
        ]);
        $jadwalMpasi->petugas()->attach($petugasAssigned->id);

        $evaluasiLampau = EvaluasiMpasiBalita::create([
            'balita_id' => $balita->id,
            'jadwal_mpasi_id' => $jadwalMpasi->id,
            'tanggal_monitoring' => Carbon::yesterday()->format('Y-m-d'),
            'asi' => true,
            'created_by' => $kader->id,
        ]);

        // Kader ditolak revisi riwayat lampau
        try {
            $this->service->updateEvaluasi($evaluasiLampau, ['asi' => false], $kader);
            $this->fail('Kader seharusnya ditolak 403 pada riwayat lampau');
        } catch (HttpException $e) {
            $this->assertEquals(403, $e->getStatusCode());
            $this->assertStringContainsString('Data riwayat MPASI terkunci', $e->getMessage());
        }

        // Petugas gizi yang tidak ditugaskan ditolak
        try {
            $this->service->updateEvaluasi($evaluasiLampau, ['asi' => false], $petugasUnassigned);
            $this->fail('Petugas gizi unassigned seharusnya ditolak 403');
        } catch (HttpException $e) {
            $this->assertEquals(403, $e->getStatusCode());
            $this->assertStringContainsString('bukan petugas yang ditugaskan', $e->getMessage());
        }

        // Petugas gizi yang ditugaskan berhasil
        $updated = $this->service->updateEvaluasi($evaluasiLampau, ['asi' => false], $petugasAssigned);
        $this->assertFalse($updated->asi);
    }

    public function test_delete_evaluasi_ditolak_untuk_non_ahli_gizi()
    {
        $kader = User::factory()->create(['role' => 'kader']);
        $evaluasi = new EvaluasiMpasiBalita();

        try {
            $this->service->deleteEvaluasi($evaluasi, $kader);
            $this->fail('Non-ahli gizi seharusnya ditolak 403');
        } catch (HttpException $e) {
            $this->assertEquals(403, $e->getStatusCode());
            $this->assertStringContainsString('HANYA dimiliki oleh Ahli Gizi', $e->getMessage());
        }
    }
}
