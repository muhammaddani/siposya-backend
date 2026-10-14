<?php

namespace App\Http\Requests\Api;

use App\Models\Balita;
use App\Models\EvaluasiMpasiBalita;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class StoreEvaluasiMpasiRequest extends BaseApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'balita_id' => ['required', 'integer', 'exists:balitas,id'],
            'jadwal_mpasi_id' => [
                'required',
                Rule::exists('jadwal_monitoring_mpasis', 'id')->where(function ($query) {
                    return $query->where('status_acc', 'disetujui')->whereNull('deleted_at');
                })
            ],
            'tanggal_monitoring' => [
                'required',
                'date',
                'before_or_equal:today',
                function ($attribute, $value, $fail) {
                    $balita = Balita::find($this->balita_id);
                    if ($balita && $balita->tgl_lahir) {
                        $tglMonitoring = Carbon::parse($value);
                        $tglLahir = Carbon::parse($balita->tgl_lahir);
                        $umurBulan = (int) $tglLahir->diffInMonths($tglMonitoring);

                        if ($umurBulan < 6 || $umurBulan > 23) {
                            $fail("Usia anak saat monitoring adalah {$umurBulan} bulan. Evaluasi MPASI hanya untuk balita usia 6-23 bulan.");

                            return;
                        }

                        $startOfQuarter = $tglMonitoring->copy()->startOfQuarter()->format('Y-m-d');
                        $endOfQuarter = $tglMonitoring->copy()->endOfQuarter()->format('Y-m-d');

                        $exists = EvaluasiMpasiBalita::where('balita_id', $balita->id)
                            ->whereBetween('tanggal_monitoring', [$startOfQuarter, $endOfQuarter])
                            ->exists();

                        if ($exists) {
                            $fail('Data gagal disimpan: Balita sudah memiliki catatan evaluasi MPASI pada triwulan ini (Triwulan '.$tglMonitoring->quarter.' Tahun '.$tglMonitoring->year.'). Satu anak hanya boleh dievaluasi 1 kali per triwulan kalender.');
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
            'balita_id' => ['description' => 'ID Balita sasaran', 'example' => 1],
            'jadwal_mpasi_id' => ['description' => 'ID Jadwal MPASI yang sudah disetujui (status_acc = disetujui)', 'example' => 2],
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
