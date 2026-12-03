<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'blok_id' => ['required', 'exists:blok,id'],
            'nomor_lahan' => ['nullable', 'string', 'max:20'],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'blok_id.required' => 'Blok wajib dipilih.',
            'jumlah.max' => 'Maksimal 500 lahan sekali tambah.',
        ];
    }
}
