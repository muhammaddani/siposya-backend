<?php

namespace App\Exports;

use App\Models\Balita;
use App\Exports\Concerns\FormatsEppgbmCells;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class BalitaIdentitasExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping
{
    use FormatsEppgbmCells;

    protected $bulan;

    protected $tahun;

    protected $posyanduId;

    // Menerima parameter bulan dan tahun dari Controller
    public function __construct($bulan, $tahun, $posyanduId = null)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->posyanduId = $posyanduId;
    }

    private $rowNumber = 0;

    // 1. Ambil datanya (Menggunakan Query agar memori tidak jebol)
    public function query()
    {
        $query = Balita::withTrashed()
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

    // 2. Tentukan Judul Kolom (Sesuai persis dengan template excel e-PPGBM)
    public function headings(): array
    {
        return [
            'No',
            'anak_ke',
            'tgl_lahir',
            'jenis_kelamin',
            'nomor_KK',
            'NIK',
            'nama_anak',
            'usia_hamil',
            'berat_lahir',
            'panjang_lahir',
            'lingkar_kepala_lahir',
            'kia',
            'kia_bayi_kecil',
            'imd',
            'nama_ortu',
            'nik_ortu',
            'hp_ortu',
            'alamat',
            'rt',
            'rw',
            'hapus',
            'pindah',
        ];
    }

    // 3. Petakan Data per Baris
    public function map($balita): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $balita->anak_ke,
            $this->tanggal($balita->tgl_lahir),
            $balita->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            $this->teks($balita->nomor_kk),
            $this->teks($balita->nik),
            strtoupper($balita->nama_anak),
            $balita->usia_hamil,
            $this->angka($balita->berat_lahir),
            $this->angka($balita->panjang_lahir),
            $this->angka($balita->lingkar_kepala_lahir),
            $balita->punya_buku_kia === null ? '' : ($balita->punya_buku_kia ? 'Ya' : 'Tidak'),
            $balita->kia_bayi_kecil === null ? '' : ($balita->kia_bayi_kecil ? 'Ya' : 'Tidak'),
            $balita->imd === null ? '' : ($balita->imd ? 'Ya' : 'Tidak'),
            strtoupper($balita->nama_ortu),
            $this->teks($balita->nik_ortu),
            $this->teks($balita->hp_ortu),
            $balita->alamat_lengkap,
            '', // rt
            '', // rw
            '', // hapus
            '', // pindah
        ];
    }
}
