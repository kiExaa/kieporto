<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentFileController extends Controller
{
    private const DISK = 'local';

    // /documents/cv  atau  /documents/riwayat-hidup  (tampil di browser)
    public function show(string $type): StreamedResponse
    {
        $document = $this->find($type);
        abort_unless($document->preview_enabled, 404);

        return $this->disk()->response(
            $document->file_path,
            $this->fileName($document),
            ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff'],
            'inline'
        );
    }

    // /documents/cv/download  (unduh) - ditolak kalau download_enabled mati
    public function download(string $type): StreamedResponse
    {
        $document = $this->find($type);
        abort_unless($document->download_enabled, 404);

        return $this->disk()->download(
            $document->file_path,
            $this->fileName($document),
            ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff']
        );
    }

    private function find(string $type): Document
    {
        // Alamat memakai tanda hubung (riwayat-hidup), database memakai garis bawah (riwayat_hidup)
        $document = Document::published()
            ->where('type', str_replace('-', '_', $type))
            ->firstOrFail();

        abort_unless($this->disk()->exists($document->file_path), 404);

        return $document;
    }

    private function fileName(Document $document): string
    {
        return Str::slug($document->title) . '.pdf';
    }

    private function disk(): FilesystemAdapter
    {
        return Storage::disk(self::DISK);
    }
}