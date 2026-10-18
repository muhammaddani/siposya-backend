<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class StoreBalitaRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'nik' => ['required', 'string', 'digits:16', Rule::unique('balitas', 'nik')],
            'nomor_kk' => ['nullable', 'string', 'digits:16'],
            'nama_anak' => ['required', 'string', 'max:255'],
            'anak_ke' => ['required', 'integer', 'min:1'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:-60 months'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'usia_hamil' => ['required', 'integer', 'min:20', 'max:45'], // Dalam minggu
            'berat_lahir' => ['required', 'numeric', 'min:0.5', 'max:10.0'], // KG; wajib agar impor e-PPGBM (Format Identitas) diterima
            'panjang_lahir' => ['nullable', 'numeric', 'min:20.0', 'max:80.0'], // CM
            'lingkar_kepala_lahir' => ['nullable', 'numeric', 'min:20.0', 'max:60.0'], // CM
            'punya_buku_kia' => ['required', 'boolean'],
            'kia_bayi_kecil' => ['required', 'boolean'],
            'imd' => ['required', 'boolean'],
            'nama_ortu' => ['required', 'string', 'max:255'],
            'nik_ortu' => ['required', 'string', 'digits:16'],
            'hp_ortu' => ['nullable', 'string', 'max:20'],
            'alamat_lengkap' => ['required', 'string'],
            'nagari_id' => ['required', 'exists:nagaris,id'],
            'posyandu_id' => [
                'required',
                'exists:posyandus,id,deleted_at,NULL',
                function ($attribute, $value, $fail) {
                    $user = auth()->user();
                    if ($user && ! in_array($user->role, ['admin', 'kepala_puskesmas'])) {
                        $allowedIds = $user->posyandus->pluck('id')->toArray();
                        if (! in_array($value, $allowedIds)) {
                            $fail('Akses ditolak. Anda tidak ditugaskan di Posyandu ini.');
                        }
                    }
                },
            ],
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'nik' => [
                'description' => 'NIK (Nomor Induk Kependudukan) anak. Terdiri dari 16 digit.',
                'example' => '1301021234567890',
            ],
            'nomor_kk' => [
                'description' => 'Nomor Kartu Keluarga. Opsional, 16 digit.',
                'example' => '1301021234567891',
            ],
            'nama_anak' => [
                'description' => 'Nama lengkap anak balita.',
                'example' => 'Budi Susanto',
            ],
            'anak_ke' => [
                'description' => 'Merupakan anak ke berapa dalam keluarga.',
                'example' => 2,
            ],
            'tgl_lahir' => [
                'description' => 'Tanggal lahir balita (Format: YYYY-MM-DD).',
                'example' => '2023-05-14',
            ],
            'jenis_kelamin' => [
                'description' => 'Jenis kelamin balita (L = Laki-laki, P = Perempuan).',
                'example' => 'L',
            ],
            'usia_hamil' => [
                'description' => 'Usia kehamilan saat ibu melahirkan anak ini (dalam minggu).',
                'example' => 38,
            ],
            'berat_lahir' => [
                'description' => 'Berat badan saat lahir (dalam KG). Wajib: kolom ini syarat impor e-PPGBM.',
                'example' => 3.2,
            ],
            'panjang_lahir' => [
                'description' => 'Panjang badan saat lahir (dalam CM).',
                'example' => 50.0,
            ],
            'lingkar_kepala_lahir' => [
                'description' => 'Lingkar kepala saat lahir (dalam CM).',
                'example' => 34.0,
            ],
            'punya_buku_kia' => [
                'description' => 'Status kepemilikan Buku KIA (1 = Ya, 0 = Tidak).',
                'example' => 1,
            ],
            'kia_bayi_kecil' => [
                'description' => 'Apakah KIA menggunakan format bayi kecil? (1 = Ya, 0 = Tidak).',
                'example' => 0,
            ],
            'imd' => [
                'description' => 'Inisiasi Menyusu Dini (1 = Ya, 0 = Tidak).',
                'example' => 1,
            ],
            'nama_ortu' => [
                'description' => 'Nama lengkap orang tua (Ibu/Ayah).',
                'example' => 'Siti Aminah',
            ],
            'nik_ortu' => [
                'description' => 'NIK orang tua.',
                'example' => '1301021122334455',
            ],
            'hp_ortu' => [
                'description' => 'Nomor HP orang tua yang bisa dihubungi.',
                'example' => '081234567890',
            ],
            'alamat_lengkap' => [
                'description' => 'Alamat tempat tinggal saat ini.',
                'example' => 'Jl. Mawar No. 10, RT 01/RW 02',
            ],
            'nagari_id' => [
                'description' => 'ID Nagari/Kelurahan tempat tinggal.',
                'example' => 1,
            ],
            'posyandu_id' => [
                'description' => 'ID Posyandu tempat anak didaftarkan.',
                'example' => 1,
            ],
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $errors = $validator->errors();
        $isSoftDeleted = false;

        if ($errors->has('nik')) {
            $nik = $this->input('nik');
            $isSoftDeleted = \App\Models\Balita::onlyTrashed()->where('nik', $nik)->exists();
        }

        $response = response()->json([
            'success' => false,
            'message' => 'Data yang dikirim tidak memenuhi aturan validasi.',
            'errors' => $errors,
            'is_soft_deleted' => $isSoftDeleted
        ], 422);

        throw new \Illuminate\Http\Exceptions\HttpResponseException($response);
    }
}
