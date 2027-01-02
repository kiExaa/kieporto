<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\WorldCategoryRequest;
use App\Models\WorldCategory;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class WorldCategoryController extends Controller
{
    public function index(): View
    {
        $categories = WorldCategory::withCount('items')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.world-categories.index', compact('categories'));
    }

    public function create(): View
    {
        $category = new WorldCategory(['status' => 'published', 'sort_order' => 0]);

        return view('admin.world-categories.create', compact('category'));
    }

    public function store(WorldCategoryRequest $request, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['name']);

        if ($request->hasFile('cover_image')) {
            try {
                $data['cover_image'] = $uploader->store($request->file('cover_image'), 'world/categories', 1600, 480);
            } catch (RuntimeException $e) {
                return back()->withErrors(['cover_image' => $e->getMessage()])->withInput();
            }
        }

        WorldCategory::create($data);

        return redirect()->route('admin.world-categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(WorldCategory $worldCategory): View
    {
        return view('admin.world-categories.edit', ['category' => $worldCategory]);
    }

    public function update(WorldCategoryRequest $request, WorldCategory $worldCategory, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request);
        // Slug dikosongkan = pertahankan yang lama
        $data['slug'] = ($data['slug'] ?? null) ?: $worldCategory->slug;

        $oldCover = null;
        if ($request->hasFile('cover_image')) {
            try {
                $newCover = $uploader->store($request->file('cover_image'), 'world/categories', 1600, 480);
            } catch (RuntimeException $e) {
                return back()->withErrors(['cover_image' => $e->getMessage()])->withInput();
            }
            $oldCover = $worldCategory->cover_image;
            $data['cover_image'] = $newCover;
        }

        $worldCategory->update($data);

        // Sampul lama dihapus setelah data baru berhasil tersimpan
        $uploader->delete($oldCover);

        return redirect()->route('admin.world-categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(WorldCategory $worldCategory, ImageUploader $uploader): RedirectResponse
    {
        // Baris item dan foto ikut terhapus otomatis (cascade), tapi file-nya harus dihapus manual
        $worldCategory->load('items.images');

        foreach ($worldCategory->items as $item) {
            foreach ($item->images as $image) {
                $uploader->delete($image->image_path);
            }
            $uploader->delete($item->preview_image);
        }
        $uploader->delete($worldCategory->cover_image);

        $worldCategory->delete();

        return redirect()->route('admin.world-categories.index')
            ->with('success', 'Kategori beserta semua item dan fotonya berhasil dihapus.');
    }

    private function payload(WorldCategoryRequest $request): array
    {
        $data = $request->safe()->except('cover_image');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function uniqueSlug(?string $slug, string $name): string
    {
        $base = $slug ?: Str::slug($name);
        $base = $base !== '' ? $base : 'kategori';

        $candidate = $base;
        $i = 2;
        while (WorldCategory::where('slug', $candidate)->exists()) {
            $candidate = $base . '-' . $i++;
        }

        return $candidate;
    }
}