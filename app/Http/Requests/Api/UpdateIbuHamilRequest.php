<?php

namespace App\Http\Requests\Api;

use App\Models\IbuHamil;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class UpdateIbuHamilRequest extends BaseApiRequest
{
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            // Identitas Utama
            'nik' => [
                'required',
                'string',
                'digits:16',
                Rule::unique('ibu_hamils', 'nik')->ignore($id),
            ],
            'no_kk' => ['nullable', 'string', 'digits:16'],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today', 'before_or_equal:-10 years'],

            // Riwayat Kehamilan & Antropometri Awal
            'kehamilan_ke' => ['nullable', 'integer', 'min:1'],
            'jarak_tahun' => ['nullable', 'integer', 'min:0'],
            'jarak_bulan' => ['nullable', 'integer', 'min:0', 'max:11'],
            'berat_badan_sebelum_hamil' => ['nullable', 'numeric', 'min:30.0', 'max:150.0'], // KG
            'tinggi_badan' => ['nullable', 'numeric', 'min:100.0', 'max:200.0'], // CM
            'lila_baseline' => ['nullable', 'numeric', 'min:15.0', 'max:50.0'], // CM
            // HPHT yang tidak diubah selalu diterima: kehamilan tetap aktif sampai 12 bulan, dan ibu
            // overdue (>= 294 hari) justru paling perlu dirapikan datanya. Bila diubah, batasnya
            // 12 bulan, sama dengan penutupan otomatis (pendaftaran baru tetap -11 bulan).
            'hpht_pendaftaran' => [
                'nullable', 'date', 'before_or_equal:today',
                function ($attribute, $value, $fail) use ($id) {
                    $hphtSekarang = IbuHamil::withoutGlobalScopes()->find($id)?->kehamilanAktif?->hpht;
                    $tanggal = Carbon::parse($value)->startOfDay();
                    if ($hphtSekarang && $tanggal->equalTo(Carbon::parse($hphtSekarang)->startOfDay())) {
                        return;
                    }
                    if ($tanggal->lt(Carbon::today()->subMonths(12))) {
                        $fail('Tanggal HPHT tidak boleh lebih dari 12 bulan yang lalu.');
                    }
                },
            ],

            // Rekam Medis Dasar
            'riwayat_penyakit' => ['nullable', 'string'],
            'alergi' => ['nullable', 'string'],

            // Administrasi KIA
            'kepemilikan_buku_kia' => ['nullable', 'integer'], // 1=Ya, 0=Tidak
            'nama_suami' => ['nullable', 'string', 'max:255'],
            'nik_suami' => ['nullable', 'string', 'digits:16'],
            'no_telp' => ['nullable', 'string', 'max:20'],

            // Wilayah & Alamat
            'alamat_lengkap' => ['required', 'string'],
            'nagari_id' => ['required', 'exists:nagaris,id'],
            'posyandu_id' => [
                'required',
                'exists:posyandus,id,deleted_at,NULL',
                function ($attribute, $value, $fail) {
                    $user = auth()->user();
                    if ($user && $user->role !== 'admin') {
                        $allowedIds = $user->posyandus->pluck('id')->toArray();
                        if (! in_array($value, $allowedIds)) {
                            $fail('Akses ditolak. Anda tidak ditugaskan di Posyandu ini.');
                        }
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nik.unique' => 'NIK ini sudah terdaftar di sistem.',
            'nik.digits' => 'NIK wajib 16 digit.',
            'hpht_pendaftaran.before_or_equal' => 'Tanggal HPHT tidak boleh melebihi hari ini.',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'nik' => ['description' => 'NIK Ibu Hamil', 'example' => '1301020000000001'],
            'no_kk' => ['description' => 'Nomor KK', 'example' => '1301020000000002'],
            'nama_ibu' => ['description' => 'Nama lengkap Ibu', 'example' => 'Ny. Fitri'],
            'tanggal_lahir' => ['description' => 'Tanggal Lahir', 'example' => '1995-08-17'],
            'kehamilan_ke' => ['description' => 'Kehamilan anak ke berapa', 'example' => 2],
            'jarak_tahun' => ['description' => 'Jarak kehamilan sebelumnya dalam tahun (0 jika anak pertama)', 'example' => 3],
            'jarak_bulan' => ['description' => 'Jarak kehamilan sebelumnya dalam bulan tambahan', 'example' => 5],
            'berat_badan_sebelum_hamil' => ['description' => 'Berat badan dasar sebelum hamil (KG)', 'example' => 55.5],
            'tinggi_badan' => ['description' => 'Tinggi badan Ibu (CM)', 'example' => 160.0],
            'lila_baseline' => ['description' => 'Lingkar Lengan Atas dasar (CM)', 'example' => 25.5],
            'hpht_pendaftaran' => ['description' => 'Hari Pertama Haid Terakhir', 'example' => '2023-09-01'],
            'riwayat_penyakit' => ['description' => 'Riwayat penyakit medis', 'example' => 'Hipertensi'],
            'alergi' => ['description' => 'Alergi obat atau makanan', 'example' => 'Paracetamol'],
            'kepemilikan_buku_kia' => ['description' => 'Memiliki buku KIA (1=Ya, 0=Tidak)', 'example' => 1],
            'nama_suami' => ['description' => 'Nama Suami', 'example' => 'Tn. Joko'],
            'nik_suami' => ['description' => 'NIK Suami', 'example' => '1301020000000003'],
            'no_telp' => ['description' => 'Nomor WhatsApp / HP', 'example' => '08123456789'],
            'alamat_lengkap' => ['description' => 'Alamat lengkap', 'example' => 'Jl. Kebenaran No 1'],
            'nagari_id' => ['description' => 'ID Nagari / Desa', 'example' => 1],
            'posyandu_id' => ['description' => 'ID Posyandu tempat berobat', 'example' => 1],
        ];
    }
}
