<?php

namespace App\Exports;

use App\Models\IbuHamil;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class BumilIdentitasExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping
{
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

    // 1. Ambil data identitas ibu hamil yang didaftarkan pada bulan terkait
    public function query()
    {
        $query = IbuHamil::withTrashed()->with(['kehamilanTerbaru' => function ($q) {
            $q->withTrashed();
        }])
            ->whereHas('kehamilanTerbaru', function ($q) {
                $q->withTrashed();
            })
            ->whereMonth('created_at', $this->bulan)
            ->whereYear('created_at', $this->tahun);

        // Filter berdasarkan posyandu_id jika parameter tersebut ada
        if ($this->posyanduId) {
            $query->where('posyandu_id', $this->posyanduId);
        }

        return $query;
    }

    // 2. Tentukan Judul Kolom (Sesuai template e-PPGBM File 5)
    public function headings(): array
    {
        return [
            'No.',
            'nama',
            'NIK',
            'no_kk',
            'kehamilan_ke',
            'tanggal_lahir',
            'berat_badan_sebelum_hamil',
            'tinggi_sebelum_hamil',
            'lila',
            'jarak_tahun',
            'jarak_bulan',
            'hpht',
            'gol_darah',
            'rhesus',
            'riwayat_penyakit',
            'alergi',
            'kepemilikan_buku_KIA',
            'jaminan',
            'no_jaminan',
            'faskes_tk1',
            'faskes_rujukan',
            'pendidikan',
            'pekerjaan',
            'nama_suami',
            'nik_suami',
            'no_telp',
            'alamat',
            'rt',
            'rw',
        ];
    }

    // 3. Petakan Data per Baris
    public function map($bumil): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            strtoupper($bumil->nama_ibu),
            "'".$bumil->nik, // NIK
            "'".$bumil->no_kk, // no_kk
            $bumil->kehamilanTerbaru?->kehamilan_ke ?? '',
            $bumil->tanggal_lahir,
            $bumil->kehamilanTerbaru?->berat_badan_sebelum_hamil ? str_replace(',', '.', (string) $bumil->kehamilanTerbaru->berat_badan_sebelum_hamil) : '',
            $bumil->tinggi_badan ? str_replace(',', '.', (string) $bumil->tinggi_badan) : '',
            $bumil->kehamilanTerbaru?->lila_baseline ? str_replace(',', '.', (string) $bumil->kehamilanTerbaru->lila_baseline) : '',
            $bumil->kehamilanTerbaru?->jarak_tahun ?? '',
            $bumil->kehamilanTerbaru?->jarak_bulan ?? '',
            $bumil->kehamilanTerbaru?->hpht ? $bumil->kehamilanTerbaru->hpht->format('Y-m-d') : '',
            $bumil->gol_darah ?? '',
            $bumil->rhesus ?? '',
            $bumil->riwayat_penyakit ?? '',
            $bumil->alergi ?? '',
            $bumil->kehamilanTerbaru ? ($bumil->kehamilanTerbaru->kepemilikan_buku_kia === null ? '' : ($bumil->kehamilanTerbaru->kepemilikan_buku_kia == 1 ? 1 : 2)) : '',
            $bumil->jaminan ?? '',
            "'".$bumil->no_jaminan,
            $bumil->faskes_tk1 ?? '',
            $bumil->faskes_rujukan ?? '',
            $bumil->pendidikan ?? '',
            $bumil->pekerjaan ?? '',
            strtoupper($bumil->nama_suami ?? ''),
            "'".$bumil->nik_suami,
            "'".$bumil->no_telp,
            $bumil->alamat_lengkap,
            '', // rt
            '', // rw
        ];
    }
}
