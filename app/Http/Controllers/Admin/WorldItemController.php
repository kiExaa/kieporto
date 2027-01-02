<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\WorldItemRequest;
use App\Models\WorldCategory;
use App\Models\WorldItem;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class WorldItemController extends Controller
{
    public function index(Request $request): View
    {
        $categories = WorldCategory::orderBy('sort_order')->orderBy('name')->get();

        // Diurutkan per kategori (mengikuti urutan kategori), lalu berdasarkan angka Urutan item
        $items = WorldItem::with('category')->withCount('images')
            ->when($request->filled('category'), fn ($q) => $q->where('world_category_id', $request->integer('category')))
            ->orderBy(
                WorldCategory::select('sort_order')->whereColumn('world_categories.id', 'world_items.world_category_id')
            )
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('admin.world-items.index', compact('categories', 'items'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $categories = WorldCategory::orderBy('sort_order')->orderBy('name')->get();

        if ($categories->isEmpty()) {
            return redirect()->route('admin.world-categories.create')
                ->with('error', 'Buat kategori dulu sebelum menambah item.');
        }

        $item = new WorldItem([
            'world_category_id' => $request->integer('category') ?: null,
            'status' => 'published',
            'sort_order' => 0,
        ]);

        return view('admin.world-items.create', compact('item', 'categories'));
    }

    public function store(WorldItemRequest $request, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('preview_image')) {
            try {
                $data['preview_image'] = $uploader->store($request->file('preview_image'), 'world/items', 1600, 480);
            } catch (RuntimeException $e) {
                return back()->withErrors(['preview_image' => $e->getMessage()])->withInput();
            }
        }

        $item = WorldItem::create($data);

        return redirect()->route('admin.world-items.edit', $item)->withFragment('gallery')
            ->with('success', 'Item dibuat. Tambahkan foto galeri di bagian bawah.');
    }

    public function edit(WorldItem $worldItem): View
    {
        $worldItem->load('images');
        $categories = WorldCategory::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.world-items.edit', ['item' => $worldItem, 'categories' => $categories]);
    }

    public function update(WorldItemRequest $request, WorldItem $worldItem, ImageUploader $uploader): RedirectResponse
    {
        $data = $this->payload($request);

        $oldPreview = null;
        if ($request->hasFile('preview_image')) {
            try {
                $newPreview = $uploader->store($request->file('preview_image'), 'world/items', 1600, 480);
            } catch (RuntimeException $e) {
                return back()->withErrors(['preview_image' => $e->getMessage()])->withInput();
            }
            $oldPreview = $worldItem->preview_image;
            $data['preview_image'] = $newPreview;
        }

        $worldItem->update($data);

        // Preview lama dihapus setelah data baru berhasil tersimpan
        $uploader->delete($oldPreview);

        return redirect()->route('admin.world-items.index', ['category' => $worldItem->world_category_id])
            ->with('success', 'Item berhasil diperbarui.');
    }

    public function destroy(WorldItem $worldItem, ImageUploader $uploader): RedirectResponse
    {
        $categoryId = $worldItem->world_category_id;

        // Baris foto ikut terhapus otomatis (cascade), tapi file-nya harus dihapus manual
        foreach ($worldItem->images as $image) {
            $uploader->delete($image->image_path);
        }
        $uploader->delete($worldItem->preview_image);

        $worldItem->delete();

        return redirect()->route('admin.world-items.index', ['category' => $categoryId])
            ->with('success', 'Item berhasil dihapus.');
    }

    private function payload(WorldItemRequest $request): array
    {
        $data = $request->safe()->except('preview_image');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}