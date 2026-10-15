<?php

namespace App\Exports;

use App\Models\KunjunganBumil;
use App\Exports\Concerns\FormatsEppgbmCells;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class BumilAncExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping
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

    // 1. Ambil data dari tabel KunjunganBumil
    public function query()
    {
        $query = KunjunganBumil::query()
            ->with([
                'ibuHamil' => function ($q) {
                    $q->withTrashed();
                },
                'kehamilan' => function ($q) {
                    $q->withTrashed();
                }
            ])
            ->whereMonth('tanggal_anc', $this->bulan)
            ->whereYear('tanggal_anc', $this->tahun)
            ->where('status_pelayanan', 'selesai')
            ->terakhirDiBulan((int) $this->bulan, (int) $this->tahun)
            // Data dobel tidak diekspor; sasaran pindah/meninggal sesudahnya tetap.
            ->whereHas('ibuHamil', fn ($q) => $q->withTrashed()->withoutGlobalScope('posyandu_tenant')->where(fn ($w) => $w->whereNull('alasan_hapus')->orWhere('alasan_hapus', '!=', 'dobel')));

        // Filter berdasarkan posyandu_id jika parameter tersebut ada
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
            'No',
            'nama',
            'NIK',
            'tgl_lahir_ibu',
            'faskes_yang_melayani_anc',
            'hpht',
            'tanggal_anc',
            'tenaga_pemeriksa',
            'riwayat_imun_tt_terakhir',
            'BERAT',
            'TINGGI',
            'LILA',
            'tekanan_darah',
            'tfu_anc',
            'presentasi_janin',
            'djj',
            'diperiksa_usg',
            'ttd_diterima',
            'mms_diterima',
            'lab_hiv',
            'lab_hepatitis',
            'lab_siphilis',
            'lab_protein_urine_anc',
            'lab_hb',
            'lab_gula_sewaktu',
            'lab_lainnya',
            'tatalaksana_anemia',
            'pre_eklampsia',
            'tatalaksana_pre_eklampsia',
            'tatalaksana_kek',
            'risiko_masalah_kesehatan_lainnya',
            'diberikan_tatalaksana_masalah_kesehatan_lainnya',
            'konseling',
            'skrinning_keswa',
            'mbg',
        ];
    }

    public function map($kunjungan): array
    {
        $this->rowNumber++;

        $tdCode = '';
        if ($kunjungan->tekanan_darah) {
            $parts = explode('/', $kunjungan->tekanan_darah);
            if (count($parts) > 0 && is_numeric($parts[0])) {
                $sistol = (int) $parts[0];
                if ($sistol < 90) {
                    $tdCode = 3; // Hipotensi
                } elseif ($sistol >= 140) {
                    $tdCode = 2; // Hipertensi
                } else {
                    $tdCode = 1; // Normal
                }
            }
        }

        return [
            $this->rowNumber,
            strtoupper($kunjungan->ibuHamil->nama_ibu),
            $this->teks($kunjungan->ibuHamil->nik),
            $this->tanggal($kunjungan->ibuHamil->tanggal_lahir),
            '', // faskes_yang_melayani_anc
            $kunjungan->kehamilan && $kunjungan->kehamilan->hpht ? $kunjungan->kehamilan->hpht->format('Y-m-d') : '',
            $kunjungan->tanggal_anc ? $kunjungan->tanggal_anc->format('Y-m-d') : '',
            '', // tenaga_pemeriksa
            '', // riwayat_imun_tt_terakhir
            $this->angka($kunjungan->berat),
            $this->angka($kunjungan->tinggi),
            $this->angka($kunjungan->lila),
            $tdCode,
            '', // tfu_anc
            '', // presentasi_janin
            '', // djj
            '', // diperiksa_usg
            $kunjungan->ttd_diterima ?? '',
            '', // mms_diterima
            '', // lab_hiv
            '', // lab_hepatitis
            '', // lab_siphilis
            '', // lab_protein_urine_anc
            '', // lab_hb
            '', // lab_gula_sewaktu
            '', // lab_lainnya
            '', // tatalaksana_anemia
            '', // pre_eklampsia
            '', // tatalaksana_pre_eklampsia
            '', // tatalaksana_kek
            '', // risiko_masalah_kesehatan_lainnya
            '', // diberikan_tatalaksana_masalah_kesehatan_lainnya
            $kunjungan->edukasi !== null ? ($kunjungan->edukasi ? 1 : 2) : '', // konseling map from edukasi
            '', // skrinning_keswa
            $kunjungan->mbg === null ? '' : ($kunjungan->mbg ? 1 : 2), // mbg: 1 = Ya, 2 = Tidak (legend template ANC)
        ];
    }
}
