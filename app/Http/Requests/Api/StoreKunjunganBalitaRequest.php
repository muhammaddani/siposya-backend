<?php

namespace App\Http\Requests\Api;

class StoreKunjunganBalitaRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'balita_id' => ['required', 'exists:balitas,id'],
            'tgl_kunjungan' => ['required', 'date', 'before_or_equal:today'],

            // Antropometri (Meja 2)
            'berat' => ['required', 'numeric', 'min:0.5', 'max:35.0'], // Maks 35KG
            'tinggi' => ['required', 'numeric', 'min:30.0', 'max:130.0'], // Maks 130CM
            'lila' => ['nullable', 'numeric', 'min:5.0', 'max:30.0'],
            'lingkar_kepala' => ['nullable', 'numeric', 'min:20.0', 'max:65.0'],
            'cara_ukur' => ['required', 'in:berdiri,terlentang'],
            'pitting_edema' => ['nullable', 'integer', 'in:1,2,3,4'], // 1: +1, 2: +2, 3: +3, 4: Tidak

            // Checklist MPASI (File 4) & Tindakan (File 6)
            'vit_a' => ['boolean'],
            'imunisasi' => ['boolean'],
            'detail_imunisasi' => ['nullable', 'string', 'max:255'],
            'checklist_perkembangan_lengkap' => ['boolean'],
            'obat_cacing' => ['boolean'],
            'rujuk' => ['boolean'],

            'asi_eksklusif' => ['boolean'],
            'mt_pangan_lokal' => ['boolean'],
            'mpasi_mbs_prohe_sesuai' => ['boolean'],
            'mbg' => ['boolean'],
            'kelas_ibu_balita' => ['boolean'],
            'edukasi' => ['boolean'],

            'catatan_kesehatan' => ['nullable', 'string'],
        ];
    }
}
