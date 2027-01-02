<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('projects', 'slug')->ignore($this->route('project')),
            ],
            'type'              => ['nullable', 'string', 'max:50'],
            'year'              => ['nullable', 'digits:4'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description'       => ['nullable', 'string', 'max:10000'],
            'problem'           => ['nullable', 'string', 'max:5000'],
            'solution'          => ['nullable', 'string', 'max:5000'],
            'features'          => ['nullable', 'string', 'max:5000'],
            'technologies'      => ['nullable', 'string', 'max:500'],
            'role'              => ['nullable', 'string', 'max:150'],
            'result'            => ['nullable', 'string', 'max:5000'],
            // Hanya http/https: mencegah link berbahaya seperti javascript:
            'project_url'       => ['nullable', 'url:http,https', 'max:255'],
            'github_url'        => ['nullable', 'url:http,https', 'max:255'],
            'cover_image' => [
                'nullable', 'image', 'mimes:jpg,jpeg,png,webp',
                'max:8192', 'dimensions:max_width=6000,max_height=6000',
            ],
            'featured'   => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'status'     => ['required', 'in:draft,published'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex'            => 'Slug hanya boleh huruf kecil, angka, dan tanda hubung (contoh: toko-badminton).',
            'slug.unique'           => 'Slug ini sudah dipakai project lain.',
            'year.digits'           => 'Tahun harus 4 angka, misalnya 2025.',
            'project_url.url'       => 'URL harus diawali http:// atau https://',
            'github_url.url'        => 'URL harus diawali http:// atau https://',
            'cover_image.uploaded'  => 'Upload gagal. Ukuran file melebihi batas server.',
            'cover_image.image'     => 'File harus berupa gambar.',
            'cover_image.mimes'     => 'Format harus JPG, PNG, atau WebP. File HEIC dari iPhone harus dikonversi ke JPG dulu.',
            'cover_image.max'       => 'Ukuran gambar maksimal 8 MB.',
            'cover_image.dimensions' => 'Dimensi gambar maksimal 6000 x 6000 piksel.',
        ];
    }
}