<?php

namespace App\Http\Requests\Api;

use App\Models\EvaluasiMpasiBalita;
use Carbon\Carbon;

class UpdateEvaluasiMpasiRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'tanggal_monitoring' => [
                'required',
                'date',
                'before_or_equal:today',
                function ($attribute, $value, $fail) {
                    $evalId = $this->route('id');
                    if (! $evalId) {
                        return;
                    }

                    $eval = EvaluasiMpasiBalita::find($evalId);
                    if ($eval && $eval->balita && $eval->balita->tgl_lahir) {
                        $tglMonitoring = Carbon::parse($value);
                        $tglLahir = Carbon::parse($eval->balita->tgl_lahir);
                        $umurBulan = (int) $tglLahir->diffInMonths($tglMonitoring);

                        if ($umurBulan < 6 || $umurBulan > 23) {
                            $fail("Usia anak saat monitoring adalah {$umurBulan} bulan. Evaluasi MPASI hanya untuk balita usia 6-23 bulan.");

                            return;
                        }

                        $startOfQuarter = $tglMonitoring->copy()->startOfQuarter()->format('Y-m-d');
                        $endOfQuarter = $tglMonitoring->copy()->endOfQuarter()->format('Y-m-d');

                        $exists = EvaluasiMpasiBalita::where('balita_id', $eval->balita_id)
                            ->whereBetween('tanggal_monitoring', [$startOfQuarter, $endOfQuarter])
                            ->where('id', '!=', $evalId)
                            ->exists();

                        if ($exists) {
                            $fail('Data gagal diperbarui: Balita sudah memiliki catatan evaluasi MPASI lain pada triwulan ini (Triwulan '.$tglMonitoring->quarter.' Tahun '.$tglMonitoring->year.'). Satu anak hanya boleh dievaluasi 1 kali per triwulan kalender.');
                        }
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
