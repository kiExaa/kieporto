<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $image = [
            'nullable', 'image', 'mimes:jpg,jpeg,png,webp',
            'max:8192', // 8 MB
            'dimensions:max_width=6000,max_height=6000',
        ];

        return [
            'full_name'          => ['required', 'string', 'max:150'],
            'professional_title' => ['required', 'string', 'max:150'],
            'short_bio'          => ['nullable', 'string', 'max:500'],
            'about'              => ['nullable', 'string', 'max:10000'],
            'email'              => ['required', 'email', 'max:150'],
            'location'           => ['nullable', 'string', 'max:150'],
            'profile_image'      => $image,
            'about_image'        => $image,
        ];
    }

    public function messages(): array
    {
        $messages = [];

        foreach (['profile_image', 'about_image'] as $field) {
            $messages["$field.uploaded"]   = 'Upload gagal. Ukuran file melebihi batas server.';
            $messages["$field.image"]      = 'File harus berupa gambar.';
            $messages["$field.mimes"]      = 'Format harus JPG, PNG, atau WebP. File HEIC dari iPhone harus dikonversi ke JPG dulu.';
            $messages["$field.max"]        = 'Ukuran gambar maksimal 8 MB.';
            $messages["$field.dimensions"] = 'Dimensi gambar maksimal 6000 x 6000 piksel.';
        }

        return $messages;
    }
}