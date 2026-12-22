<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePermintaanRequest extends FormRequest
{
    /**
     * Hak akses sudah diperiksa di route lewat PermintaanPolicy::create.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Hanya ruang_id dan catatan yang diterima dari form; user_id dan status ditetapkan server.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ruang_id' => ['required', 'integer', 'exists:ruangs,id'],
            'catatan' => ['required', 'string', 'max:200'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ruang_id.required' => 'Ruang wajib dipilih.',
            'ruang_id.integer' => 'Ruang yang dipilih tidak valid.',
            'ruang_id.exists' => 'Ruang yang dipilih tidak ditemukan.',
            'catatan.required' => 'Catatan wajib diisi.',
            'catatan.max' => 'Catatan maksimal 200 karakter.',
        ];
    }
}
