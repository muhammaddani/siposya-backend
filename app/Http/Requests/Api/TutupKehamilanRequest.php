<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TutupKehamilanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => 'required|string|in:selesai,keguguran',
            'tanggal_selesai' => 'required|date|before_or_equal:today',
            'catatan' => 'nullable|string|max:1000',
            // nullable: form FE selalu mengirim kedua field (kosong -> null) walau status keguguran.
            'persalinan_ke' => 'nullable|required_if:status,selesai|integer|min:1',
            'tempat_persalinan' => 'nullable|required_if:status,selesai|string|max:255',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'status' => ['description' => 'Status penutupan kehamilan (selesai/keguguran)', 'example' => 'selesai'],
            'tanggal_selesai' => ['description' => 'Tanggal melahirkan atau keguguran (YYYY-MM-DD)', 'example' => '2024-05-15'],
            'catatan' => ['description' => 'Catatan klinis tambahan', 'example' => 'Lahir normal tanpa komplikasi'],
            'persalinan_ke' => ['description' => 'Persalinan anak ke berapa (wajib jika status=selesai)', 'example' => 1],
            'tempat_persalinan' => ['description' => 'Tempat bersalin (wajib jika status=selesai)', 'example' => 'Puskesmas Harapan'],
        ];
    }
}
