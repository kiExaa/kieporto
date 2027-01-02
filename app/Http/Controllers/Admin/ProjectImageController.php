<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class ProjectImageController extends Controller
{
    public function store(Request $request, Project $project, ImageUploader $uploader): RedirectResponse
    {
        $request->validate([
            'images'   => ['required', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:max_width=6000,max_height=6000'],
        ], [
            'images.required'   => 'Pilih minimal satu gambar.',
            'images.max'        => 'Maksimal 10 gambar sekali unggah.',
            'images.*.uploaded' => 'Upload gagal. Ukuran file melebihi batas server.',
            'images.*.image'    => 'Semua file harus berupa gambar.',
            'images.*.mimes'    => 'Format harus JPG, PNG, atau WebP. File HEIC harus dikonversi ke JPG dulu.',
            'images.*.max'      => 'Ukuran tiap gambar maksimal 8 MB.',
            'images.*.dimensions' => 'Dimensi gambar maksimal 6000 x 6000 piksel.',
        ]);

        // Simpan semua file dulu; kalau ada yang gagal, buang yang sudah masuk
        $stored = [];
        try {
            foreach ($request->file('images') as $file) {
                $stored[] = $uploader->store($file, 'projects/screenshots', 1920, 480);
            }
        } catch (RuntimeException $e) {
            foreach ($stored as $path) {
                $uploader->delete($path);
            }

            return back()->withErrors(['images' => $e->getMessage()]);
        }

        $next = (int) ProjectImage::where('project_id', $project->id)->max('sort_order');
        foreach ($stored as $path) {
            $project->images()->create(['image_path' => $path, 'sort_order' => ++$next]);
        }

        return $this->back($project, count($stored) . ' screenshot berhasil diunggah.');
    }

    public function update(Request $request, Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless((int) $image->project_id === (int) $project->id, 404);

        $data = $request->validate([
            'caption'    => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $image->update([
            'caption'    => $data['caption'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return $this->back($project, 'Screenshot diperbarui.');
    }

    public function destroy(Project $project, ProjectImage $image, ImageUploader $uploader): RedirectResponse
    {
        abort_unless((int) $image->project_id === (int) $project->id, 404);

        $uploader->delete($image->image_path);
        $image->delete();

        return $this->back($project, 'Screenshot dihapus.');
    }

    private function back(Project $project, string $message): RedirectResponse
    {
        return redirect()->route('admin.projects.edit', $project)
            ->withFragment('screenshots')
            ->with('success', $message);
    }
}