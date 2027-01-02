<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorldItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'world_category_id' => ['required', 'integer', 'exists:world_categories,id'],
            'title'             => ['required', 'string', 'max:150'],
            'description'       => ['nullable', 'string', 'max:10000'],
            'preview_image' => [
                'nullable', 'image', 'mimes:jpg,jpeg,png,webp',
                'max:16384', 'dimensions:max_width=6000,max_height=6000',
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'status'     => ['required', 'in:draft,published'],
        ];
    }

    public function messages(): array
    {
        return [
            'world_category_id.required' => 'Pilih kategori.',
            'world_category_id.exists'   => 'Kategori tidak ditemukan.',
            'preview_image.uploaded'     => 'Upload gagal. Ukuran file melebihi batas server.',
            'preview_image.image'        => 'File harus berupa gambar.',
            'preview_image.mimes'        => 'Format harus JPG, PNG, atau WebP. File HEIC harus dikonversi ke JPG dulu.',
            'preview_image.max'          => 'Ukuran gambar maksimal 16 MB.',
            'preview_image.dimensions'   => 'Dimensi gambar maksimal 6000 x 6000 piksel.',
        ];
    }
}