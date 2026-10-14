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

    /** Tanggal kalender Y-m-d; null/kosong menjadi sel kosong. */
    protected function tanggal($value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return ($value instanceof \DateTimeInterface ? Carbon::instance($value) : Carbon::parse($value))->format('Y-m-d');
    }
}
