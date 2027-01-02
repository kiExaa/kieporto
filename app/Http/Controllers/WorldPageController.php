<?php

namespace App\Http\Controllers;

use App\Models\WorldCategory;
use App\Models\WorldItem;
use App\Support\SiteData;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class WorldPageController extends Controller
{
    public function index(): View
    {
        $common = SiteData::common();
        $categories = $this->categories();

        return view('site.pages.world', array_merge(
            $common,
            SiteData::meta($common['profile'], 'My World'),
            compact('categories')
        ));
    }

    public function category(string $slug): View
    {
        // Hanya kategori Published yang punya item Published; selain itu 404
        $category = $this->categories()->firstWhere('slug', $slug);
        abort_if($category === null, 404);

        $common = SiteData::common();

        return view('site.pages.world-category', array_merge(
            $common,
            SiteData::meta($common['profile'], $category->name, $category->description, $category->cardImageUrl()),
            compact('category')
        ));
    }

    public function item(string $slug, int $item): View
    {
        $category = WorldCategory::published()->where('slug', $slug)->firstOrFail();

        // Item harus Published dan benar-benar milik kategori di alamat tersebut
        $worldItem = WorldItem::published()
            ->where('world_category_id', $category->id)
            ->with('images')
            ->findOrFail($item);

        $common = SiteData::common();

        return view('site.pages.world-item', array_merge(
            $common,
            SiteData::meta(
                $common['profile'],
                $worldItem->title . ' - ' . $category->name,
                $worldItem->description ?: $category->description,
                $worldItem->preview_url ?: $category->cover_url
            ),
            ['category' => $category, 'item' => $worldItem]
        ));
    }

    private function categories(): Collection
    {
        return WorldCategory::published()->ordered()->orderBy('name')
            ->with(['items' => fn ($q) => $q->published()])
            ->get()
            ->filter(fn ($category) => $category->items->isNotEmpty())
            ->values();
    }
}