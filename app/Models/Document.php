<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use Publishable;

    // Jenis dokumen yang diizinkan: kode di database => nama tampilan
    public const TYPES = [
        'cv'            => 'CV',
        'riwayat_hidup' => 'Riwayat Hidup',
    ];

    protected $fillable = [
        'title', 'type', 'file_path', 'thumbnail_path',
        'preview_enabled', 'download_enabled', 'status',
    ];

    protected $casts = [
        'preview_enabled' => 'boolean',
        'download_enabled' => 'boolean',
    ];

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}