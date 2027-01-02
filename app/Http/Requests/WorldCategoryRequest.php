<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorldCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('world_categories', 'slug')->ignore($this->route('world_category')),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover_image' => [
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
            'slug.regex'             => 'Slug hanya boleh huruf kecil, angka, dan tanda hubung (contoh: hometown).',
            'slug.unique'            => 'Slug ini sudah dipakai kategori lain.',
            'cover_image.uploaded'   => 'Upload gagal. Ukuran file melebihi batas server.',
            'cover_image.image'      => 'File harus berupa gambar.',
            'cover_image.mimes'      => 'Format harus JPG, PNG, atau WebP. File HEIC harus dikonversi ke JPG dulu.',
            'cover_image.max'        => 'Ukuran gambar maksimal 16 MB.',
            'cover_image.dimensions' => 'Dimensi gambar maksimal 6000 x 6000 piksel.',
        ];
    }
}