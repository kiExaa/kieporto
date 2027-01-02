<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DocumentRequest;
use App\Models\Document;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    private const DISK = 'local'; // folder privat: storage/app/private

    public function index(): View
    {
        $documents = Document::orderBy('type')->get();

        return view('admin.documents.index', compact('documents'));
    }

    public function create(): View
    {
        // Aman secara bawaan: download mati, centang sendiri hanya untuk dokumen yang boleh diunduh
        $document = new Document([
            'preview_enabled' => true,
            'download_enabled' => false,
            'status' => 'published',
        ]);

        return view('admin.documents.create', compact('document'));
    }

    public function store(DocumentRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('file');
        $data['file_path'] = $this->storePdf($request);
        $data['preview_enabled'] = $request->boolean('preview_enabled');
        $data['download_enabled'] = $request->boolean('download_enabled');

        Document::create($data);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function edit(Document $document): View
    {
        return view('admin.documents.edit', compact('document'));
    }

    public function update(DocumentRequest $request, Document $document): RedirectResponse
    {
        $data = $request->safe()->except('file');
        $data['preview_enabled'] = $request->boolean('preview_enabled');
        $data['download_enabled'] = $request->boolean('download_enabled');

        $oldPath = null;
        if ($request->hasFile('file')) {
            $oldPath = $document->file_path;
            $data['file_path'] = $this->storePdf($request);
        }

        $document->update($data);

        // File lama dihapus setelah data baru berhasil tersimpan
        if ($oldPath) {
            $this->disk()->delete($oldPath);
        }

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $this->disk()->delete($document->file_path);
        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }

    // Untuk admin: lihat file apa adanya, tanpa terpengaruh saklar view/download/status
    public function file(Document $document): StreamedResponse
    {
        abort_unless($this->disk()->exists($document->file_path), 404);

        return $this->disk()->response(
            $document->file_path,
            Str::slug($document->title) . '.pdf',
            ['Content-Type' => 'application/pdf'],
            'inline'
        );
    }

    private function storePdf(DocumentRequest $request): string
    {
        /** @var UploadedFile $file */
        $file = $request->file('file');

        // Nama acak; nama asli file dari pengguna tidak pernah dipakai
        $name = strtolower((string) Str::ulid()) . '.pdf';

        return $file->storeAs('documents', $name, self::DISK);
    }

    private function disk(): FilesystemAdapter
    {
        return Storage::disk(self::DISK);
    }
}