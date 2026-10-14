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

    /**
     * Baris judul template impor e-PPGBM resmi (contoh_format_*.xls/xlsx dari pengguna,
     * 2026-10-15), disalin persis termasuk huruf besar-kecil dan urutan kolom.
     */
    public static function templateResmiProvider(): array
    {
        return [
            '1 identitas balita' => [BalitaIdentitasExport::class, ['No', 'anak_ke', 'tgl_lahir', 'jenis_kelamin', 'nomor_KK', 'NIK', 'nama_anak', 'usia_hamil', 'berat_lahir', 'panjang_lahir', 'lingkar_kepala_lahir', 'kia', 'kia_bayi_kecil', 'imd', 'nama_ortu', 'nik_ortu', 'hp_ortu', 'alamat', 'rt', 'rw', 'hapus', 'pindah']],
            '2 ukur balita' => [BalitaUkurExport::class, ['No', 'NIK', 'nama_anak', 'TANGGALUKUR', 'BERAT', 'TINGGI', 'LILA', 'lingkar_kepala', 'Pitting_edema', 'CARAUKUR', 'vita', 'asi_bulan_0', 'asi_bulan_1', 'asi_bulan_2', 'asi_bulan_3', 'asi_bulan_4', 'asi_bulan_5', 'asi_bulan_6', 'kelas_ibu_balita', 'mbg']],
            '3 mpasi' => [BalitaMpasiExport::class, ['No', 'NIK', 'Nama', 'tgl_monitoring', 'asi', 'sereal', 'kacang', 'susu', 'daging/unggas', 'telur', 'buah_sayur_vita', 'buah_sayur_lain', 'dapat_intervensi']],
            '4 identitas bumil' => [BumilIdentitasExport::class, ['No.', 'nama', 'NIK', 'no_kk', 'kehamilan_ke', 'tanggal_lahir', 'berat_badan_sebelum_hamil', 'tinggi_sebelum_hamil', 'lila', 'jarak_tahun', 'jarak_bulan', 'hpht', 'gol_darah', 'rhesus', 'riwayat_penyakit', 'alergi', 'kepemilikan_buku_KIA', 'jaminan', 'no_jaminan', 'faskes_tk1', 'faskes_rujukan', 'pendidikan', 'pekerjaan', 'nama_suami', 'nik_suami', 'no_telp', 'alamat', 'rt', 'rw']],
            '5 anc' => [BumilAncExport::class, ['No', 'nama', 'NIK', 'tgl_lahir_ibu', 'faskes_yang_melayani_anc', 'hpht', 'tanggal_anc', 'tenaga_pemeriksa', 'riwayat_imun_tt_terakhir', 'BERAT', 'TINGGI', 'LILA', 'tekanan_darah', 'tfu_anc', 'presentasi_janin', 'djj', 'diperiksa_usg', 'ttd_diterima', 'mms_diterima', 'lab_hiv', 'lab_hepatitis', 'lab_siphilis', 'lab_protein_urine_anc', 'lab_hb', 'lab_gula_sewaktu', 'lab_lainnya', 'tatalaksana_anemia', 'pre_eklampsia', 'tatalaksana_pre_eklampsia', 'tatalaksana_kek', 'risiko_masalah_kesehatan_lainnya', 'diberikan_tatalaksana_masalah_kesehatan_lainnya', 'konseling', 'skrinning_keswa', 'mbg']],
            '6 nifas' => [NifasPncExport::class, ['NIK', 'tanggal_melahirkan', 'tanggal_kunjungan', 'jenis_tenaga', 'tempat', 'kesadaran', 'perdarahan_masif', 'kejang', 'syok', 'frekuensi_pernafasan', 'frekuensi_nadi', 'tekanan_darah', 'suhu_tubuh', 'tanda_infeksi_perineum', 'tanda_infeksi_jahitan_sc', 'kondisi_payudara', 'kontraksi_uterus', 'warna_lokhia', 'lokhia_berbau', 'produksi_asi', 'buang_air_kecil', 'buang_air_besar', 'konseling_perawatan_bbl', 'mood', 'wajah_bengkak', 'kaki_bengkak', 'tangan_bengkak', 'diberikan_ttd', 'diberikan_mms', 'diberikan_vit_a', 'dicatat_buku_kia', 'terapi_tindakan', 'dirujuk']],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('templateResmiProvider')]
    public function test_judul_kolom_sama_persis_dengan_template_resmi(string $kelas, array $judulTemplate)
    {
        $this->assertSame($judulTemplate, (new $kelas(10, 2026))->headings());
    }

    public function test_anc_mengisi_mbg_dengan_kode_legend()
    {
        // Kolom mbg dulu tidak ada di ekspor ANC; legend template: 1 = Ya, 2 = Tidak.
        $export = new BumilAncExport(10, 2026);
        $kolom = array_search('mbg', $export->headings(), true);
        $baris = function ($mbg) use ($export) {
            $k = (new KunjunganBumil)->forceFill(['tanggal_anc' => '2026-10-05', 'mbg' => $mbg]);
            $k->setRelation('ibuHamil', $this->ibu());
            $k->setRelation('kehamilan', null);

            return $export->map($k);
        };

        $this->assertSame(1, $baris(1)[$kolom]);
        $this->assertSame(2, $baris(0)[$kolom]);
        $this->assertSame('', $baris(null)[$kolom]);
        $this->assertCount(count($export->headings()), $baris(1));
    }

    public function test_angka_desimal_tanpa_nol_di_belakang()
    {
        // Kolom decimal:2 tersimpan '2.50'; template memakai '2.5' dan '48'.
        $balita = (new Balita)->forceFill([
            'tgl_lahir' => '2025-01-15', 'jenis_kelamin' => 'P', 'nik' => '1301021501250002', 'nama_anak' => 'Ani',
            'nama_ortu' => 'Siti', 'berat_lahir' => '2.50', 'panjang_lahir' => '48.00', 'lingkar_kepala_lahir' => '33.25',
        ]);
        $export = new BalitaIdentitasExport(10, 2026);
        $row = $export->map($balita);
        $kolom = fn ($nama) => array_search($nama, $export->headings(), true);

        $this->assertSame('2.5', $row[$kolom('berat_lahir')]);
        $this->assertSame('48', $row[$kolom('panjang_lahir')]);
        $this->assertSame('33.25', $row[$kolom('lingkar_kepala_lahir')]);

        $balita->berat_lahir = null;
        $this->assertSame('', $export->map($balita)[$kolom('berat_lahir')]);
    }

    public function test_nifas_tempat_diisi_nama_posyandu_layanan()
    {
        $kehamilan = (new Kehamilan)->forceFill(['status' => 'selesai', 'tanggal_selesai' => '2026-09-20']);
        $kehamilan->setRelation('ibu', $this->ibu());
        $jadwal = (new \App\Models\JadwalPosyandu)->forceFill(['tanggal_sesi' => '2026-10-01']);
        $jadwal->setRelation('posyandu', (new \App\Models\Posyandu)->forceFill(['nama_posyandu' => 'Posyandu Melati 1']));
        $kunjungan = (new KunjunganNifas)->forceFill(['tanggal_kunjungan' => '2026-10-01']);
        $kunjungan->setRelation('kehamilan', $kehamilan);
        $kunjungan->setRelation('jadwalPosyandu', $jadwal);

        $export = new NifasPncExport(10, 2026);
        $row = $export->map($kunjungan);
        $kolom = fn ($nama) => array_search($nama, $export->headings(), true);

        $this->assertSame('Posyandu Melati 1', $row[$kolom('tempat')]);
        // Kolom wajib yang tidak dikumpulkan posyandu tetap kosong (tidak ditebak).
        foreach (['jenis_tenaga', 'kesadaran', 'perdarahan_masif', 'kejang', 'syok'] as $wajib) {
            $this->assertSame('', $row[$kolom($wajib)], $wajib);
        }

        $kunjungan->setRelation('jadwalPosyandu', null);
        $this->assertSame('', $export->map($kunjungan)[$kolom('tempat')]);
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
