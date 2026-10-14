<?php

namespace Tests\Unit\Services;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\MasterWilayahService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterWilayahServiceTest extends TestCase
{
    use RefreshDatabase;

    protected MasterWilayahService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new MasterWilayahService();
    }

    public function test_delete_nagari_ditolak_rapi_bila_posyandunya_sudah_dihapus_atau_dipakai_sasaran()
    {
        // BE2#4: posyandu soft-deleted & domisili balita lolos dari cek lama lalu gagal di FK (500).
        $service = new \App\Services\MasterWilayahService;

        $nagariA = \App\Models\Nagari::factory()->create();
        \App\Models\Posyandu::factory()->create(['nagari_id' => $nagariA->id])->delete();
        try {
            $service->deleteNagari($nagariA->id);
            $this->fail('Nagari dengan posyandu terhapus seharusnya ditolak');
        } catch (\Exception $e) {
            $this->assertSame(400, $e->getCode());
            $this->assertStringContainsString('termasuk yang sudah dihapus', $e->getMessage());
        }

        $nagariB = \App\Models\Nagari::factory()->create();
        $posyanduLain = \App\Models\Posyandu::factory()->create(['nagari_id' => \App\Models\Nagari::factory()->create()->id]);
        \App\Models\Balita::factory()->create(['posyandu_id' => $posyanduLain->id, 'nagari_id' => $nagariB->id]);
        try {
            $service->deleteNagari($nagariB->id);
            $this->fail('Nagari yang menjadi domisili balita seharusnya ditolak');
        } catch (\Exception $e) {
            $this->assertSame(400, $e->getCode());
            $this->assertStringContainsString('domisili', $e->getMessage());
        }

        $this->assertDatabaseHas('nagaris', ['id' => $nagariA->id]);
        $this->assertDatabaseHas('nagaris', ['id' => $nagariB->id]);
    }

    public function test_delete_nagari_gagal_jika_masih_memiliki_posyandu_terhubung()
    {
        $nagari = Nagari::factory()->create();
        Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(400);
        $this->expectExceptionMessage('Tidak dapat menghapus Nagari karena masih terdapat 1 Posyandu yang terhubung');

        $this->service->deleteNagari($nagari->id);
    }

    public function test_delete_nagari_berhasil_jika_tidak_memiliki_posyandu()
    {
        $nagari = Nagari::factory()->create();

        $this->service->deleteNagari($nagari->id);

        $this->assertDatabaseMissing('nagaris', ['id' => $nagari->id]);
    }

    public function test_delete_posyandu_gagal_jika_memiliki_sasaran_balita()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        Balita::factory()->create(['posyandu_id' => $posyandu->id]);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(422);
        $this->expectExceptionMessage('Gagal menghapus. Masih ada data sasaran Balita/Ibu Hamil atau Petugas yang terdaftar di Posyandu ini.');

        $this->service->deletePosyandu($posyandu);
    }

    public function test_delete_posyandu_gagal_jika_memiliki_sasaran_ibu_hamil()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        IbuHamil::factory()->create(['posyandu_id' => $posyandu->id]);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(422);
        $this->expectExceptionMessage('Gagal menghapus. Masih ada data sasaran Balita/Ibu Hamil atau Petugas yang terdaftar di Posyandu ini.');

        $this->service->deletePosyandu($posyandu);
    }

    public function test_delete_posyandu_gagal_jika_memiliki_petugas_terdaftar()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $kader = User::factory()->create(['role' => 'kader']);
        $kader->posyandus()->attach($posyandu->id);

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(422);
        $this->expectExceptionMessage('Gagal menghapus. Masih ada data sasaran Balita/Ibu Hamil atau Petugas yang terdaftar di Posyandu ini.');

        $this->service->deletePosyandu($posyandu);
    }

    public function test_delete_posyandu_berhasil_soft_delete_jika_bersih()
    {
        $nagari = Nagari::factory()->create();
        $posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);

        $this->service->deletePosyandu($posyandu);

        $this->assertSoftDeleted('posyandus', ['id' => $posyandu->id]);
    }
}
