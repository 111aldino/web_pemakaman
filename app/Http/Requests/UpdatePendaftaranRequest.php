<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Diperiksa lebih lanjut dengan Policy di controller.
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_wafat' => ['required', 'date', 'before_or_equal:today'],
            'tanggal_dimakamkan' => ['required', 'date', 'after_or_equal:tanggal_wafat'],
            'ahli_waris' => ['required', 'array', 'min:1'],
            'ahli_waris.*.nama' => ['required', 'string', 'max:255'],
            'ahli_waris.*.no_hp' => ['required', 'string', 'max:20'],
            'ahli_waris.*.alamat' => ['required', 'string', 'max:1000'],
            'ahli_waris.*.user_id' => ['nullable', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama jenazah wajib diisi.',
            'tanggal_wafat.required' => 'Tanggal wafat wajib diisi.',
            'tanggal_dimakamkan.required' => 'Tanggal dimakamkan wajib diisi.',
            'tanggal_dimakamkan.after_or_equal' => 'Tanggal dimakamkan tidak boleh sebelum tanggal wafat.',
            'ahli_waris.required' => 'Minimal satu ahli waris wajib dicatat.',
            'ahli_waris.*.nama.required' => 'Nama ahli waris wajib diisi.',
            'ahli_waris.*.no_hp.required' => 'Nomor HP ahli waris wajib diisi.',
            'ahli_waris.*.alamat.required' => 'Alamat ahli waris wajib diisi.',
        ];
    }
}
