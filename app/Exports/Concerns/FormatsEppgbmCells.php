<?php

namespace App\Exports\Concerns;

use Carbon\Carbon;

/**
 * Format sel untuk ekspor e-PPGBM.
 *
 * Kelas ekspor memakai StringValueBinder, jadi setiap sel sudah ditulis bertipe teks:
 * NIK/No KK/No HP aman dari notasi ilmiah tanpa awalan apostrof. Apostrof justru ikut
 * tersimpan sebagai karakter literal (NIK menjadi 17 karakter).
 */
trait FormatsEppgbmCells
{
    /** Nilai identitas (NIK, No KK, No HP) sebagai teks apa adanya; null menjadi sel kosong. */
    protected function teks($value): string
    {
        return $value === null ? '' : (string) $value;
    }

    /**
     * Angka desimal dengan titik dan tanpa nol di belakang (kolom decimal:2 tersimpan '2.50'):
     * 2.50 -> 2.5, 48.00 -> 48, seperti baris contoh template. Null/kosong menjadi sel kosong.
     */
    protected function angka($value): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        $teks = str_replace(',', '.', (string) $value);

        return str_contains($teks, '.') ? rtrim(rtrim($teks, '0'), '.') : $teks;
    }

    /** Tanggal kalender Y-m-d; null/kosong menjadi sel kosong. */
    protected function tanggal($value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return ($value instanceof \DateTimeInterface ? Carbon::instance($value) : Carbon::parse($value))->format('Y-m-d');
    }
}
