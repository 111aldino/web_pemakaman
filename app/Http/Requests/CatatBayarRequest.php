<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatatBayarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Diperiksa dengan Policy di controller.
    }

    public function rules(): array
    {
        return [
            'tgl_bayar' => ['required', 'date', 'before_or_equal:today'],
            'dibayar_oleh' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tgl_bayar.required' => 'Tanggal bayar wajib diisi.',
            'tgl_bayar.before_or_equal' => 'Tanggal bayar tidak boleh di masa depan.',
            'dibayar_oleh.required' => 'Nama pembayar wajib diisi.',
        ];
    }
}
