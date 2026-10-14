<?php

namespace App\Http\Requests\Api;

use App\Models\EvaluasiMpasiBalita;
use Carbon\Carbon;

class UpdateEvaluasiMpasiRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            // Tanggal monitoring mengikuti kunjungan (sesi atau sweeping) dan menentukan kunci
            // riwayat, jadi tidak boleh diubah: memindahkannya akan melewati penguncian dua arah
            // (data hari ini menjadi riwayat, atau riwayat terbuka lagi untuk kader).
            'tanggal_monitoring' => [
                'sometimes',
                'date',
                function ($attribute, $value, $fail) {
                    $eval = EvaluasiMpasiBalita::find($this->route('id'));
                    if ($eval && Carbon::parse($value)->toDateString() !== $eval->tanggal_monitoring->toDateString()) {
                        $fail('Tanggal monitoring tidak dapat diubah karena mengikuti tanggal kunjungan. Bila tanggalnya salah, hapus evaluasi ini lalu catat ulang pada kunjungan yang benar.');
                    }
                },
            ],

            'asi' => ['boolean'],
            'mpasi_sereal' => ['boolean'],
            'mpasi_kacang' => ['boolean'],
            'mpasi_susu' => ['boolean'],
            'mpasi_daging_unggas' => ['boolean'],
            'mpasi_telur' => ['boolean'],
            'mpasi_buah_sayur_vita' => ['boolean'],
            'mpasi_buah_sayur_lain' => ['boolean'],
            'dapat_intervensi' => ['boolean'],


        ];
    }

    public function bodyParameters(): array
    {
        return [
            'tanggal_monitoring' => ['description' => 'Tanggal pencatatan monitoring', 'example' => '2024-06-15'],
            'asi' => ['description' => 'Mendapat ASI (1=Ya, 0=Tidak)', 'example' => 1],
            'mpasi_sereal' => ['description' => 'Mendapat MPASI Sereal/Biji-bijian', 'example' => 1],
            'mpasi_kacang' => ['description' => 'Mendapat MPASI Kacang-kacangan', 'example' => 0],
            'mpasi_susu' => ['description' => 'Mendapat MPASI Susu Olahan', 'example' => 0],
            'mpasi_daging_unggas' => ['description' => 'Mendapat MPASI Daging/Unggas/Ikan', 'example' => 1],
            'mpasi_telur' => ['description' => 'Mendapat MPASI Telur', 'example' => 1],
            'mpasi_buah_sayur_vita' => ['description' => 'Mendapat MPASI Buah/Sayur kaya Vit A', 'example' => 1],
            'mpasi_buah_sayur_lain' => ['description' => 'Mendapat MPASI Buah/Sayur lainnya', 'example' => 0],
            'dapat_intervensi' => ['description' => 'Mendapat intervensi MPASI tambahan', 'example' => 0],

        ];
    }
}
