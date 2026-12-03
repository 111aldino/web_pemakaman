<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlasanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan wajib ditulis.',
        ];
    }
}
