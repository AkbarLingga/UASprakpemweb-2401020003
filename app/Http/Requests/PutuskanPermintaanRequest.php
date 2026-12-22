<?php

namespace App\Http\Requests;

use App\Models\Permintaan;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PutuskanPermintaanRequest extends FormRequest
{
    /**
     * Hak akses sudah diperiksa di route lewat PermintaanPolicy::putuskan.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([Permintaan::STATUS_DISETUJUI, Permintaan::STATUS_DITOLAK])],
            'catatan_admin' => ['required', 'string', 'max:200'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Pilih setujui atau tolak.',
            'status.in' => 'Putusan hanya boleh disetujui atau ditolak.',
            'catatan_admin.required' => 'Catatan keputusan wajib diisi.',
            'catatan_admin.max' => 'Catatan keputusan maksimal 200 karakter.',
        ];
    }
}
