<?php

namespace App\Http\Requests;

use App\Models\Document;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');

        return [
            'title' => ['required', 'string', 'max:100'],
            // Satu jenis hanya boleh punya satu dokumen (satu CV, satu Riwayat Hidup)
            'type' => [
                'required',
                Rule::in(array_keys(Document::TYPES)),
                Rule::unique('documents', 'type')->ignore($this->route('document')),
            ],
            'file' => [
                $isCreate ? 'required' : 'nullable',
                'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:10240', // 10 MB
            ],
            'preview_enabled'  => ['nullable', 'boolean'],
            'download_enabled' => ['nullable', 'boolean'],
            'status' => ['required', 'in:draft,published'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.unique'    => 'Dokumen jenis ini sudah ada. Edit dokumen yang ada untuk mengganti file-nya.',
            'file.required'  => 'File PDF wajib dipilih.',
            'file.mimes'     => 'File harus berformat PDF.',
            'file.mimetypes' => 'File harus berformat PDF.',
            'file.max'       => 'Ukuran PDF maksimal 10 MB.',
            'file.uploaded'  => 'Upload gagal. Ukuran file melebihi batas server.',
        ];
    }
}