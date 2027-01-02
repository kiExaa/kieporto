<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::withCount('images')->orderBy('sort_order')->orderBy('title')->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        // Bawaan Draft: project yang datanya belum lengkap tidak langsung tampil di website
        $project = new Project(['status' => 'draft', 'featured' => false, 'sort_order' => 0]);

        return view('admin.projects.create', compact('project'));
    }

    public function store(ProjectRequest $request, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title']);

        if ($request->hasFile('cover_image')) {
            try {
                $data['cover_image'] = $uploader->store($request->file('cover_image'), 'projects', 1600, 480);
            } catch (RuntimeException $e) {
                return back()->withErrors(['cover_image' => $e->getMessage()])->withInput();
            }
        }

        $project = Project::create($data);

        return redirect()->route('admin.projects.edit', $project)->withFragment('screenshots')
            ->with('success', 'Project dibuat. Tambahkan screenshot di bagian bawah.');
    }

    public function edit(Project $project): View
    {
        $project->load('images');

        return view('admin.projects.edit', compact('project'));
    }

    public function update(ProjectRequest $request, Project $project, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request);
        // Slug dikosongkan = pertahankan yang lama
        $data['slug'] = ($data['slug'] ?? null) ?: $project->slug;

        $oldCover = null;
        if ($request->hasFile('cover_image')) {
            try {
                $newCover = $uploader->store($request->file('cover_image'), 'projects', 1600, 480);
            } catch (RuntimeException $e) {
                return back()->withErrors(['cover_image' => $e->getMessage()])->withInput();
            }
            $oldCover = $project->cover_image;
            $data['cover_image'] = $newCover;
        }

        $project->update($data);

        // Sampul lama dihapus setelah data baru berhasil tersimpan
        $uploader->delete($oldCover);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project, ImageUploader $uploader): RedirectResponse
    {
        // Baris screenshot ikut terhapus otomatis (cascade), tapi file-nya harus dihapus manual
        foreach ($project->images as $image) {
            $uploader->delete($image->image_path);
        }
        $uploader->delete($project->cover_image);

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    private function payload(ProjectRequest $request): array
    {
        $data = $request->safe()->except('cover_image');
        $data['featured'] = $request->boolean('featured');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function uniqueSlug(?string $slug, string $title): string
    {
        $base = $slug ?: Str::slug($title);
        $base = $base !== '' ? $base : 'project';

        $candidate = $base;
        $i = 2;
        while (Project::where('slug', $candidate)->exists()) {
            $candidate = $base . '-' . $i++;
        }

        return $candidate;
    }
}