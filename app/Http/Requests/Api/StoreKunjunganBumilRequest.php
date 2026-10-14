<?php

namespace App\Http\Requests\Api;

class StoreKunjunganBumilRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            // Relasi & Waktu
            'ibu_hamil_id' => ['required', 'exists:ibu_hamils,id'],
            'tanggal_anc' => ['required', 'date', 'before_or_equal:today'],

            // Meja 2: Pemeriksaan Fisik Dasar (Kader)
            'berat' => ['required', 'numeric', 'min:30.0', 'max:150.0'],
            'tinggi' => ['required', 'numeric', 'min:100.0', 'max:200.0'],
            'lila' => ['required', 'numeric', 'min:15.0', 'max:50.0'],

            // Meja 4: Pemeriksaan Klinis (Nakes/Bidan)
            'tekanan_darah' => ['required', 'integer'], // Kamus Kemenkes

            // Pemberian Suplemen
            'ttd_diterima' => ['required', 'integer', 'min:0', 'max:90'], // Butir TTD
            'rujuk' => ['boolean'],

            // Meja 5: Edukasi
            'edukasi' => ['boolean'],
            'mt_bumil_kek' => ['boolean'],
            'mbg' => ['boolean'],
        ];
    }
}
