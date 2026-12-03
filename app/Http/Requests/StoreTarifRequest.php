<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTarifRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $tarifId = $this->route('tarif')?->id;

        return [
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'jenis_blok' => ['required', Rule::in(['umum', 'khusus'])],
            'nominal' => ['required', 'integer', 'min:0'],
            'jatuh_tempo' => ['required', 'date'],
            // Unik per pasangan tahun + jenis blok (diabaikan saat mengubah data sendiri).
            'pasangan' => [Rule::unique('tarif_retribusi', 'tahun')
                ->where(fn ($q) => $q->where('jenis_blok', $this->input('jenis_blok')))
                ->ignore($tarifId)],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['pasangan' => $this->input('tahun')]);
    }

    public function messages(): array
    {
        return [
            'tahun.required' => 'Tahun tarif wajib diisi.',
            'jenis_blok.required' => 'Jenis blok wajib dipilih.',
            'nominal.required' => 'Nominal tarif wajib diisi.',
            'jatuh_tempo.required' => 'Jatuh tempo wajib diisi.',
            'pasangan.unique' => 'Tarif untuk tahun dan jenis blok tersebut sudah ada.',
        ];
    }
}
