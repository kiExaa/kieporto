<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExperienceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:150'],
            'organization' => ['required', 'string', 'max:150'],
            'location'     => ['nullable', 'string', 'max:150'],
            'start_date'   => ['required', 'string', 'max:20'],
            'end_date'     => ['nullable', 'string', 'max:20'],
            'description'  => ['nullable', 'string', 'max:5000'],
            'sort_order'   => ['nullable', 'integer', 'min:0', 'max:9999'],
            'status'       => ['required', 'in:draft,published'],
        ];
    }
}