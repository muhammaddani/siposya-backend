<?php

namespace App\Exports;

use App\Models\IbuHamil;
use App\Exports\Concerns\FormatsEppgbmCells;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class BumilIdentitasExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping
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
            ->whereYear('created_at', $this->tahun)
            ->belumDihapusPadaAkhirBulan($this->bulan, $this->tahun)
            // Masih terdaftar pada akhir bulan (yang dipulihkan belakangan tidak masuk surut) & bukan data dobel.
            ->terdaftarPadaTanggal(\Carbon\Carbon::createFromDate((int) $this->tahun, (int) $this->bulan, 1)->endOfMonth())
            ->where(fn ($w) => $w->whereNull('alasan_hapus')->orWhere('alasan_hapus', '!=', 'dobel'));

        // Posyandu PENDAFTARAN (baris riwayat pertama), bukan posyandu saat ini: ekspor ulang bulan
        // lama tidak berubah walaupun sasaran kemudian dimutasi. Akses ke posyandu sudah divalidasi
        // ExportService, jadi tenant scope (posyandu saat ini) dilepas. Pelaporan mutasi = SIGIZI.
        if ($this->posyanduId) {
            $query->withoutGlobalScope('posyandu_tenant')->didaftarkanDiPosyandu((int) $this->posyanduId);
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
            $this->teks($bumil->nik), // NIK
            $this->teks($bumil->no_kk), // no_kk
            $bumil->kehamilanTerbaru?->kehamilan_ke ?? '',
            $this->tanggal($bumil->tanggal_lahir),
            $this->angka($bumil->kehamilanTerbaru?->berat_badan_sebelum_hamil),
            $this->angka($bumil->tinggi_badan),
            $this->angka($bumil->kehamilanTerbaru?->lila_baseline),
            $bumil->kehamilanTerbaru?->jarak_tahun ?? '',
            $bumil->kehamilanTerbaru?->jarak_bulan ?? '',
            $bumil->kehamilanTerbaru?->hpht ? $bumil->kehamilanTerbaru->hpht->format('Y-m-d') : '',
            // 8 kolom berikut tidak dikumpulkan di posyandu (posyandu hanya pengumpul data sekunder;
            // diisi faskes/SIGIZI). Keputusan pengguna 2026-10-15: dibiarkan kosong.
            '', // gol_darah: belum dicatat di SIPOSYA
            '', // rhesus: belum dicatat di SIPOSYA
            $bumil->riwayat_penyakit ?? '',
            $bumil->alergi ?? '',
            $bumil->kehamilanTerbaru ? ($bumil->kehamilanTerbaru->kepemilikan_buku_kia === null ? '' : ($bumil->kehamilanTerbaru->kepemilikan_buku_kia == 1 ? 1 : 2)) : '',
            '', // jaminan: belum dicatat di SIPOSYA
            '', // no_jaminan: belum dicatat di SIPOSYA
            '', // faskes_tk1: belum dicatat di SIPOSYA
            '', // faskes_rujukan: belum dicatat di SIPOSYA
            '', // pendidikan: belum dicatat di SIPOSYA
            '', // pekerjaan: belum dicatat di SIPOSYA
            strtoupper($bumil->nama_suami ?? ''),
            $this->teks($bumil->nik_suami),
            $this->teks($bumil->no_telp),
            $bumil->alamat_lengkap,
            '', // rt
            '', // rw
        ];
    }
}
