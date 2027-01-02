<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SocialLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'platform'   => ['required', 'string', 'max:50'],
            'label'      => ['nullable', 'string', 'max:100'],
            'url'        => ['required', 'string', 'max:255', 'regex:/^(https?:\/\/|mailto:)/i'],
            'icon'       => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'status'     => ['required', 'in:draft,published'],
        ];
    }

    public function messages(): array
    {
        return [
            'url.regex' => 'URL harus diawali http://, https://, atau mailto:',
        ];
    }
}