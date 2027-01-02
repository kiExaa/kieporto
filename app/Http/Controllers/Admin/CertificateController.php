<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CertificateRequest;
use App\Models\Certificate;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class CertificateController extends Controller
{
    public function index(): View
    {
        $certificates = Certificate::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.certificates.index', compact('certificates'));
    }

    public function create(): View
    {
        $certificate = new Certificate(['status' => 'published', 'featured' => false, 'sort_order' => 0]);

        return view('admin.certificates.create', compact('certificate'));
    }

    public function store(CertificateRequest $request, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request);

        try {
            $data['file_path'] = $uploader->store($request->file('file'), 'certificates', 2200, 480);
        } catch (RuntimeException $e) {
            return back()->withErrors(['file' => $e->getMessage()])->withInput();
        }

        Certificate::create($data);

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    public function edit(Certificate $certificate): View
    {
        return view('admin.certificates.edit', compact('certificate'));
    }

    public function update(CertificateRequest $request, Certificate $certificate, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request);

        $oldFile = null;
        if ($request->hasFile('file')) {
            try {
                $newFile = $uploader->store($request->file('file'), 'certificates', 2200, 480);
            } catch (RuntimeException $e) {
                return back()->withErrors(['file' => $e->getMessage()])->withInput();
            }
            $oldFile = $certificate->file_path;
            $data['file_path'] = $newFile;
        }

        $certificate->update($data);

        // Gambar lama (beserta thumbnail-nya) dihapus setelah data baru berhasil tersimpan
        $uploader->delete($oldFile);

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Sertifikat berhasil diperbarui.');
    }

    public function destroy(Certificate $certificate, ImageUploader $uploader): RedirectResponse
    {
        $uploader->delete($certificate->file_path);
        $certificate->delete();

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Sertifikat berhasil dihapus.');
    }

    private function payload(CertificateRequest $request): array
    {
        $data = $request->safe()->except('file');
        $data['featured'] = $request->boolean('featured');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}