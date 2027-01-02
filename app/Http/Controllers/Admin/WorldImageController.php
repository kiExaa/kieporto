<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorldImage;
use App\Models\WorldItem;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class WorldImageController extends Controller
{
    public function store(Request $request, WorldItem $worldItem, ImageUploader $uploader): RedirectResponse
    {
        $request->validate([
            'images'   => ['required', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:16384', 'dimensions:max_width=6000,max_height=6000'],
        ], [
            'images.required'     => 'Pilih minimal satu gambar.',
            'images.max'          => 'Maksimal 10 gambar sekali unggah.',
            'images.*.uploaded'   => 'Upload gagal. Ukuran file melebihi batas server.',
            'images.*.image'      => 'Semua file harus berupa gambar.',
            'images.*.mimes'      => 'Format harus JPG, PNG, atau WebP. File HEIC harus dikonversi ke JPG dulu.',
            'images.*.max'        => 'Ukuran tiap gambar maksimal 16 MB.',
            'images.*.dimensions' => 'Dimensi gambar maksimal 6000 x 6000 piksel.',
        ]);

        // Simpan semua file dulu; kalau ada yang gagal, buang yang sudah masuk
        $stored = [];
        try {
            foreach ($request->file('images') as $file) {
                $stored[] = $uploader->store($file, 'world/gallery', 1920, 480);
            }
        } catch (RuntimeException $e) {
            foreach ($stored as $path) {
                $uploader->delete($path);
            }

            return back()->withErrors(['images' => $e->getMessage()]);
        }

        $next = (int) WorldImage::where('world_item_id', $worldItem->id)->max('sort_order');
        foreach ($stored as $path) {
            $worldItem->images()->create(['image_path' => $path, 'sort_order' => ++$next]);
        }

        return $this->back($worldItem, count($stored) . ' foto berhasil diunggah.');
    }

    public function update(Request $request, WorldItem $worldItem, WorldImage $image): RedirectResponse
    {
        abort_unless((int) $image->world_item_id === (int) $worldItem->id, 404);

        $data = $request->validate([
            'caption'    => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $image->update([
            'caption'    => $data['caption'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return $this->back($worldItem, 'Foto diperbarui.');
    }

    public function destroy(WorldItem $worldItem, WorldImage $image, ImageUploader $uploader): RedirectResponse
    {
        abort_unless((int) $image->world_item_id === (int) $worldItem->id, 404);

        $uploader->delete($image->image_path);
        $image->delete();

        return $this->back($worldItem, 'Foto dihapus.');
    }

    private function back(WorldItem $worldItem, string $message): RedirectResponse
    {
        return redirect()->route('admin.world-items.edit', $worldItem)
            ->withFragment('gallery')
            ->with('success', $message);
    }
}