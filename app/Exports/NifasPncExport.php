<?php

namespace App\Exports;

use App\Models\KunjunganNifas;
use App\Exports\Concerns\FormatsEppgbmCells;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class NifasPncExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping
{
    use FormatsEppgbmCells;

    protected $bulan;

    protected $tahun;

    protected $posyanduId;

    public function __construct($bulan, $tahun, $posyanduId = null)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->posyanduId = $posyanduId;
    }

    private $rowNumber = 0;

    public function query()
    {
        $query = KunjunganNifas::query()
            ->with([
                'kehamilan' => function ($q) {
                    $q->withTrashed();
                },
                'kehamilan.ibu' => function ($q) {
                    $q->withTrashed();
                },
                // Kolom 'tempat': posyandu tempat layanan, tetap terbaca walau sudah dihapus.
                'jadwalPosyandu' => function ($q) {
                    $q->withTrashed()->withoutGlobalScope('posyandu_tenant');
                },
                'jadwalPosyandu.posyandu' => function ($q) {
                    $q->withTrashed();
                },
            ])
            ->whereMonth('tanggal_kunjungan', $this->bulan)
            ->whereYear('tanggal_kunjungan', $this->tahun)
            ->where('status_pelayanan', 'selesai')
            ->terakhirDiBulan((int) $this->bulan, (int) $this->tahun)
            // Data dobel tidak diekspor; ibu pindah/meninggal sesudahnya tetap.
            ->whereHas('kehamilan', fn ($k) => $k->withTrashed()->whereHas('ibu', fn ($q) => $q->withTrashed()->withoutGlobalScope('posyandu_tenant')->where(fn ($w) => $w->whereNull('alasan_hapus')->orWhere('alasan_hapus', '!=', 'dobel'))));

        if ($this->posyanduId) {
            $query->whereHas('jadwalPosyandu', function ($q) {
                $q->where('posyandu_id', $this->posyanduId);
            });
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'NIK',
            'tanggal_melahirkan',
            'tanggal_kunjungan',
            'jenis_tenaga',
            'tempat',
            'kesadaran',
            'perdarahan_masif',
            'kejang',
            'syok',
            'frekuensi_pernafasan',
            'frekuensi_nadi',
            'tekanan_darah',
            'suhu_tubuh',
            'tanda_infeksi_perineum',
            'tanda_infeksi_jahitan_sc',
            'kondisi_payudara',
            'kontraksi_uterus',
            'warna_lokhia',
            'lokhia_berbau',
            'produksi_asi',
            'buang_air_kecil',
            'buang_air_besar',
            'konseling_perawatan_bbl',
            'mood',
            'wajah_bengkak',
            'kaki_bengkak',
            'tangan_bengkak',
            'diberikan_ttd',
            'diberikan_mms',
            'diberikan_vit_a',
            'dicatat_buku_kia',
            'terapi_tindakan',
            'dirujuk',
        ];
    }

    public function map($kunjungan): array
    {
        $this->rowNumber++;

        $ibu = $kunjungan->kehamilan->ibu ?? null;
        $persalinan = $kunjungan->kehamilan ?? null;

        $tdCode = '';
        if ($kunjungan->tekanan_darah) {
            $parts = explode('/', $kunjungan->tekanan_darah);
            if (count($parts) > 0 && is_numeric($parts[0])) {
                $sistol = (int) $parts[0];
                if ($sistol < 90) {
                    $tdCode = 1; // Hipotensi
                } elseif ($sistol >= 140) {
                    $tdCode = 3; // Hipertensi
                } else {
                    $tdCode = 2; // Normal
                }
            }
        }

        return [
            $this->teks($ibu?->nik),
            // Tanggal persalinan disimpan di kehamilans.tanggal_selesai (kolom tanggal_persalinan tidak ada)
            $this->tanggal($persalinan?->tanggal_selesai),
            $kunjungan->tanggal_kunjungan ? $kunjungan->tanggal_kunjungan->format('Y-m-d') : '',
            // jenis_tenaga, kesadaran, perdarahan_masif, kejang, syok WAJIB menurut template, tetapi
            // tidak dikumpulkan di posyandu (pengumpul data sekunder). Keputusan pengguna 2026-10-15:
            // dibiarkan kosong; petugas melengkapinya di file hasil ekspor sebelum impor.
            '', // jenis_tenaga
            // tempat: teks bebas "nama faskes pemeriksa". Diisi nama posyandu tempat layanan
            // (keputusan pengguna 2026-10-15; posyandu bukan faskes, petugas dapat menggantinya).
            $kunjungan->jadwalPosyandu?->posyandu?->nama_posyandu ?? '',
            '', // kesadaran
            '', // perdarahan_masif
            '', // kejang
            '', // syok
            '', // frekuensi_pernafasan
            '', // frekuensi_nadi
            $tdCode,
            '', // suhu_tubuh
            '', // tanda_infeksi_perineum
            '', // tanda_infeksi_jahitan_sc
            '', // kondisi_payudara
            '', // kontraksi_uterus
            '', // warna_lokhia
            '', // lokhia_berbau
            '', // produksi_asi: tidak dicatat SIPOSYA (kolom 'menyusui' = ya/tidak, bukan banyak/sedikit/tidak ada)
            '', // buang_air_kecil
            '', // buang_air_besar
            '', // konseling_perawatan_bbl: dikosongkan (edukasi general != konseling bbl khusus)
            '', // mood
            '', // wajah_bengkak
            '', // kaki_bengkak
            '', // tangan_bengkak
            '', // diberikan_ttd
            '', // diberikan_mms
            $kunjungan->pemberian_vit_a === null ? '' : ($kunjungan->pemberian_vit_a ? '1' : '0'), // diberikan_vit_a: sama dengan vita balita (kosong jika tidak diisi)
            '', // dicatat_buku_kia: dikosongkan (menunggu input riil)
            '', // terapi_tindakan: dikosongkan (KB tidak otomatis masuk terapi/tindakan medis)
            '', // dirujuk
        ];
    }
}
