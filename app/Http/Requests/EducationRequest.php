<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EducationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Route sudah dilindungi middleware 'auth', jadi cukup true di sini
        return true;
    }

    public function rules(): array
    {
        return [
            'institution' => ['required', 'string', 'max:150'],
            'major'       => ['nullable', 'string', 'max:150'],
            'degree'      => ['nullable', 'string', 'max:100'],
            'start_year'  => ['required', 'integer', 'digits:4'],
            // 'integer' wajib ada supaya 'gte' membandingkan sebagai angka, bukan panjang teks
            'end_year'    => ['nullable', 'integer', 'digits:4', 'gte:start_year'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sort_order'  => ['nullable', 'integer', 'min:0', 'max:9999'],
            'status'      => ['required', 'in:draft,published'],
        ];
    }
}