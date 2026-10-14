<?php

namespace Tests\Unit\Exports;

use App\Exports\BalitaIdentitasExport;
use App\Exports\BalitaMpasiExport;
use App\Exports\BalitaUkurExport;
use App\Exports\BumilAncExport;
use App\Exports\BumilIdentitasExport;
use App\Exports\NifasPncExport;
use App\Models\Balita;
use App\Models\EvaluasiMpasiBalita;
use App\Models\IbuHamil;
use App\Models\Kehamilan;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\KunjunganNifas;
use Tests\TestCase;

/**
 * Menguji isi baris ekspor e-PPGBM (map()) memakai model in-memory, tanpa database.
 * File ekspor ditulis dengan StringValueBinder: setiap sel sudah bertipe teks, sehingga
 * awalan apostrof akan ikut tersimpan sebagai karakter literal.
 */
class EppgbmExportMappingTest extends TestCase
{
    private function ibu(array $attrs = []): IbuHamil
    {
        return (new IbuHamil)->forceFill(array_merge([
            'nik' => '1301024107950001',
            'no_kk' => '1301020101950001',
            'nama_ibu' => 'Siti',
            'tanggal_lahir' => '1995-07-01',
            'nik_suami' => null,
            'no_telp' => null,
            'alamat_lengkap' => 'Jl. Contoh',
        ], $attrs));
    }

    public function test_nifas_mengisi_tanggal_melahirkan_dari_tanggal_selesai()
    {
        $kehamilan = (new Kehamilan)->forceFill(['status' => 'selesai', 'tanggal_selesai' => '2026-09-20', 'hpht' => '2025-12-10']);
        $kehamilan->setRelation('ibu', $this->ibu());
        $kunjungan = (new KunjunganNifas)->forceFill(['tanggal_kunjungan' => '2026-10-01', 'menyusui' => true]);
        $kunjungan->setRelation('kehamilan', $kehamilan);

        $row = (new NifasPncExport(10, 2026))->map($kunjungan);

        $this->assertSame('1301024107950001', $row[0]);
        $this->assertSame('2026-09-20', $row[1]);
        $this->assertSame('2026-10-01', $row[2]);
    }

    public function test_vit_a_nifas_kosong_jika_tidak_diisi_sama_seperti_balita()
    {
        $kehamilan = (new Kehamilan)->forceFill(['status' => 'selesai', 'tanggal_selesai' => '2026-09-20']);
        $kehamilan->setRelation('ibu', $this->ibu());
        $buatKunjungan = function ($vitA) use ($kehamilan) {
            $k = (new KunjunganNifas)->forceFill(['tanggal_kunjungan' => '2026-10-01', 'pemberian_vit_a' => $vitA]);
            $k->setRelation('kehamilan', $kehamilan);

            return $k;
        };

        $kolomVitA = array_search('diberikan_vit_a', (new NifasPncExport(10, 2026))->headings(), true);
        $export = new NifasPncExport(10, 2026);

        $this->assertSame('', $export->map($buatKunjungan(null))[$kolomVitA]);
        $this->assertSame('1', $export->map($buatKunjungan(true))[$kolomVitA]);
        $this->assertSame('0', $export->map($buatKunjungan(false))[$kolomVitA]);
    }

    public function test_produksi_asi_nifas_kosong_karena_tidak_dicatat()
    {
        // 'menyusui' (ya/tidak) bukan ukuran produksi ASI (banyak/sedikit/tidak ada); jangan ditebak.
        $kehamilan = (new Kehamilan)->forceFill(['status' => 'selesai', 'tanggal_selesai' => '2026-09-20']);
        $kehamilan->setRelation('ibu', $this->ibu());
        $kolom = array_search('produksi_asi', (new NifasPncExport(10, 2026))->headings(), true);

        foreach ([true, false] as $menyusui) {
            $k = (new KunjunganNifas)->forceFill(['tanggal_kunjungan' => '2026-10-01', 'menyusui' => $menyusui]);
            $k->setRelation('kehamilan', $kehamilan);
            $this->assertSame('', (new NifasPncExport(10, 2026))->map($k)[$kolom]);
        }
    }

    public function test_identitas_bumil_tanpa_apostrof_dan_tanggal_lahir_y_m_d()
    {
        $ibu = $this->ibu();
        $ibu->setRelation('kehamilanTerbaru', (new Kehamilan)->forceFill(['kehamilan_ke' => 1, 'hpht' => '2026-03-01']));

        $row = (new BumilIdentitasExport(10, 2026))->map($ibu);

        $this->assertSame('1301024107950001', $row[2]);   // NIK
        $this->assertSame('1301020101950001', $row[3]);   // no_kk
        $this->assertSame('1995-07-01', $row[5]);         // tanggal_lahir, bukan 'Y-m-d H:i:s'
        $this->assertSame('', $row[18]);                  // no_jaminan kosong, bukan "'"
        $this->assertSame('', $row[24]);                  // nik_suami kosong
        $this->assertSame('', $row[25]);                  // no_telp kosong
    }

    public function test_identitas_balita_tanpa_apostrof()
    {
        $balita = (new Balita)->forceFill([
            'tgl_lahir' => '2025-01-15',
            'jenis_kelamin' => 'L',
            'nomor_kk' => null,
            'nik' => '1301021501250001',
            'nama_anak' => 'Budi',
            'nama_ortu' => 'Siti',
            'nik_ortu' => '1301024107950001',
            'hp_ortu' => '081234567890',
        ]);

        $row = (new BalitaIdentitasExport(10, 2026))->map($balita);

        $this->assertSame('2025-01-15', $row[2]);
        $this->assertSame('', $row[4]);                   // nomor_kk kosong, bukan "'"
        $this->assertSame('1301021501250001', $row[5]);
        $this->assertSame('1301024107950001', $row[15]);
        $this->assertSame('081234567890', $row[16]);
    }

    public function test_anc_tanggal_lahir_ibu_y_m_d_dan_nik_tanpa_apostrof()
    {
        $kunjungan = (new KunjunganBumil)->forceFill(['tanggal_anc' => '2026-10-05']);
        $kunjungan->setRelation('ibuHamil', $this->ibu());
        $kunjungan->setRelation('kehamilan', (new Kehamilan)->forceFill(['hpht' => '2026-03-01']));

        $row = (new BumilAncExport(10, 2026))->map($kunjungan);

        $this->assertSame('1301024107950001', $row[2]);
        $this->assertSame('1995-07-01', $row[3]);
    }

    public function test_ukur_asi_bulan_memakai_bulan_penuh_saat_umur_pecahan()
    {
        // 3 bulan 15 hari: diffInMonths Carbon 3 = 3.4x (float). Harus masuk kolom asi_bulan_3.
        $kunjungan = (new KunjunganBalita)->forceFill(['tgl_kunjungan' => '2026-04-16', 'asi_eksklusif' => true]);
        $kunjungan->setRelation('balita', (new Balita)->forceFill(['nik' => '1301020101260001', 'nama_anak' => 'Ani', 'tgl_lahir' => '2026-01-01']));

        $export = new BalitaUkurExport(4, 2026);
        $row = $export->map($kunjungan);
        $kolom = fn ($nama) => array_search($nama, $export->headings(), true);

        $this->assertSame(1, $row[$kolom('asi_bulan_3')]);
        $this->assertSame(2, $row[$kolom('asi_bulan_4')]);
    }

    public function test_mpasi_tidak_crash_jika_balita_tidak_terlihat()
    {
        // Balita bisa null bila sudah dimutasi ke posyandu di luar wilayah pengekspor (tenant scope).
        $evaluasi = (new EvaluasiMpasiBalita)->forceFill(['tanggal_monitoring' => '2026-09-10']);
        $evaluasi->setRelation('balita', null);

        $row = (new BalitaMpasiExport(9, 2026))->map($evaluasi);

        $this->assertSame('', $row[1]);
        $this->assertSame('2026-09-10', $row[3]);
    }
}
