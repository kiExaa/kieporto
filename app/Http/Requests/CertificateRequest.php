<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');

        return [
            'title'              => ['required', 'string', 'max:150'],
            'issuer'             => ['nullable', 'string', 'max:150'],
            'issue_date'         => ['nullable', 'string', 'max:20'],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'file' => [
                $isCreate ? 'required' : 'nullable',
                'image', 'mimes:jpg,jpeg,png,webp',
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
            'file.required'   => 'Gambar sertifikat wajib dipilih.',
            'file.uploaded'   => 'Upload gagal. Ukuran file melebihi batas server.',
            'file.image'      => 'File harus berupa gambar.',
            'file.mimes'      => 'Format harus JPG, PNG, atau WebP. File HEIC dari iPhone harus dikonversi ke JPG dulu.',
            'file.max'        => 'Ukuran gambar maksimal 8 MB.',
            'file.dimensions' => 'Dimensi gambar maksimal 6000 x 6000 piksel.',
        ];
    }
}