<?php

namespace App\Exports;

use App\Models\EvaluasiMpasiBalita;
use App\Exports\Concerns\FormatsEppgbmCells;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

// StringValueBinder: NIK 16 digit harus ditulis sebagai teks (angka Excel hanya presisi 15 digit).
class BalitaMpasiExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping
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

    // 1. Ambil data kunjungan balita di bulan tersebut
    public function query()
    {
        $query = EvaluasiMpasiBalita::query()
            ->with(['balita' => function ($q) {
                $q->withTrashed();
            }])
            ->whereMonth('tanggal_monitoring', $this->bulan)
            ->whereYear('tanggal_monitoring', $this->tahun)
            // Data dobel tidak diekspor.
            ->whereHas('balita', fn ($q) => $q->withTrashed()->withoutGlobalScope('posyandu_tenant')->where(fn ($w) => $w->whereNull('alasan_hapus')->orWhere('alasan_hapus', '!=', 'dobel')));

        // Filter berdasarkan posyandu_id jika parameter tersebut ada
        if ($this->posyanduId) {
            $query->whereHas('jadwalMpasi.jadwalPosyandu', function ($q) {
                $q->where('posyandu_id', $this->posyanduId);
            });
        }

        return $query;
    }

    // 2. Tentukan Judul Kolom (Sesuai template e-PPGBM File 4)
    public function headings(): array
    {
        return [
            'No',
            'NIK',
            'Nama',
            'tgl_monitoring',
            'asi',
            'sereal',
            'kacang',
            'susu',
            'daging/unggas',
            'telur',
            'buah_sayur_vita',
            'buah_sayur_lain',
            'dapat_intervensi',
        ];
    }

    // 3. Petakan Data per Baris (Konversi Boolean ke Integer 1/0)
    public function map($evaluasi): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $this->teks($evaluasi->balita?->nik),
            strtoupper($evaluasi->balita?->nama_anak ?? ''),
            $evaluasi->tanggal_monitoring ? $evaluasi->tanggal_monitoring->format('Y-m-d') : '',
            $evaluasi->asi === null ? '' : ($evaluasi->asi ? '1' : '0'),
            $evaluasi->mpasi_sereal === null ? '' : ($evaluasi->mpasi_sereal ? '1' : '0'),
            $evaluasi->mpasi_kacang === null ? '' : ($evaluasi->mpasi_kacang ? '1' : '0'),
            $evaluasi->mpasi_susu === null ? '' : ($evaluasi->mpasi_susu ? '1' : '0'),
            $evaluasi->mpasi_daging_unggas === null ? '' : ($evaluasi->mpasi_daging_unggas ? '1' : '0'),
            $evaluasi->mpasi_telur === null ? '' : ($evaluasi->mpasi_telur ? '1' : '0'),
            $evaluasi->mpasi_buah_sayur_vita === null ? '' : ($evaluasi->mpasi_buah_sayur_vita ? '1' : '0'),
            $evaluasi->mpasi_buah_sayur_lain === null ? '' : ($evaluasi->mpasi_buah_sayur_lain ? '1' : '0'),
            $evaluasi->dapat_intervensi === null ? '' : ($evaluasi->dapat_intervensi ? '1' : '0'),
        ];
    }
}
