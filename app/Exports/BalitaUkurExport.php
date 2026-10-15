<?php

namespace App\Exports;

use App\Models\KunjunganBalita;
use Carbon\Carbon;
use App\Exports\Concerns\FormatsEppgbmCells;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class BalitaUkurExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping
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

    // 1. Ambil data dari tabel Kunjungan (Bukan tabel Balita)
    public function query()
    {
        // Eager load relasi 'balita' agar performa database tidak lambat (N+1 Problem)
        $query = KunjunganBalita::query()
            ->with(['balita' => function ($q) {
                $q->withTrashed();
            }])
            ->whereMonth('tgl_kunjungan', $this->bulan)
            ->whereYear('tgl_kunjungan', $this->tahun)
            ->where('status_pelayanan', 'selesai')
            ->terakhirDiBulan((int) $this->bulan, (int) $this->tahun)
            // Data dobel tidak diekspor; sasaran pindah/meninggal sesudahnya tetap (kunjungannya terjadi).
            ->whereHas('balita', fn ($q) => $q->withTrashed()->withoutGlobalScope('posyandu_tenant')->where(fn ($w) => $w->whereNull('alasan_hapus')->orWhere('alasan_hapus', '!=', 'dobel')));

        // Filter berdasarkan posyandu_id jika parameter tersebut ada
        if ($this->posyanduId) {
            $query->whereHas('jadwalPosyandu', function ($q) {
                $q->where('posyandu_id', $this->posyanduId);
            });
        }

        return $query;
    }

    // 2. Tentukan Judul Kolom (Sesuai template e-PPGBM File 2)
    public function headings(): array
    {
        return [
            'No',
            'NIK',
            'nama_anak',
            'TANGGALUKUR',
            'BERAT',
            'TINGGI',
            'LILA',
            'lingkar_kepala',
            'Pitting_edema',
            'CARAUKUR',
            'vita',
            'asi_bulan_0',
            'asi_bulan_1',
            'asi_bulan_2',
            'asi_bulan_3',
            'asi_bulan_4',
            'asi_bulan_5',
            'asi_bulan_6',
            'kelas_ibu_balita',
            'mbg',
        ];
    }

    // 3. Petakan Data per Baris
    public function map($kunjungan): array
    {
        $this->rowNumber++;

        // Hitung umur bayi dalam bulan saat pengukuran dilakukan
        $tglLahir = Carbon::parse($kunjungan->balita->tgl_lahir);
        $tglKunjungan = Carbon::parse($kunjungan->tgl_kunjungan);
        // Carbon 3 mengembalikan float (mis. 3.5); kolom ASI memakai bulan penuh sebagai indeks.
        $umurBulan = (int) $tglLahir->diffInMonths($tglKunjungan);

        // Petakan status ASI eksklusif sesuai bulan umur bayi saat ini
        $asiBulan = array_fill(0, 7, '');
        if ($umurBulan >= 0 && $umurBulan <= 6) {
            $asiBulan[$umurBulan] = $kunjungan->asi_eksklusif ? 1 : 0;
        }

        return [
            $this->rowNumber,
            $this->teks($kunjungan->balita->nik),
            strtoupper($kunjungan->balita->nama_anak),
            $kunjungan->tgl_kunjungan ? $kunjungan->tgl_kunjungan->format('Y-m-d') : '',
            $this->angka($kunjungan->berat),
            $this->angka($kunjungan->tinggi),
            $this->angka($kunjungan->lila),
            $this->angka($kunjungan->lingkar_kepala),
            $kunjungan->pitting_edema ?? '',
            $kunjungan->cara_ukur ? (strtolower($kunjungan->cara_ukur) === 'berdiri' ? 2 : 1) : '',
            $kunjungan->vit_a === null ? '' : ($kunjungan->vit_a ? '1' : '0'),
            $asiBulan[0] !== '' ? $asiBulan[0] : 2,
            $asiBulan[1] !== '' ? $asiBulan[1] : 2,
            $asiBulan[2] !== '' ? $asiBulan[2] : 2,
            $asiBulan[3] !== '' ? $asiBulan[3] : 2,
            $asiBulan[4] !== '' ? $asiBulan[4] : 2,
            $asiBulan[5] !== '' ? $asiBulan[5] : 2,
            $asiBulan[6] !== '' ? $asiBulan[6] : 2,
            $kunjungan->kelas_ibu_balita === null ? '' : ($kunjungan->kelas_ibu_balita ? '1' : '0'),
            $kunjungan->mbg === null ? '' : ($kunjungan->mbg ? '1' : '0'),
        ];
    }
}
