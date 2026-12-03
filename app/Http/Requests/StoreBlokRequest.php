<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBlokRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $blokId = $this->route('blok')?->id;

        return [
            'nama_blok' => ['required', 'string', 'max:50', Rule::unique('blok', 'nama_blok')->ignore($blokId)],
            'jenis' => ['required', Rule::in(['umum', 'khusus'])],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_blok.required' => 'Nama blok wajib diisi.',
            'nama_blok.unique' => 'Nama blok sudah digunakan.',
            'jenis.required' => 'Jenis blok wajib dipilih.',
        ];
    }
}
