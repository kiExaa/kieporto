<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Support\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorldCategory extends Model
{
    use Publishable;

    protected $fillable = [
        'name', 'slug', 'description', 'cover_image', 'sort_order', 'status',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(WorldItem::class)->orderBy('sort_order')->orderBy('id');
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->cover_image));
    }

    protected function coverThumbUrl(): Attribute
    {
        return Attribute::get(fn () => Media::thumbUrl($this->cover_image));
    }

    // Gambar untuk kartu: sampul kategori, atau preview item pertama kalau sampul belum ada
    public function cardImageUrl(): ?string
    {
        if ($this->cover_url) {
            return $this->cover_url;
        }

        $first = $this->relationLoaded('items') ? $this->items->first() : $this->items()->first();

        return $first?->preview_url;
    }

    // Tombol Explore: langsung ke item kalau hanya ada satu, kalau tidak ke daftar item
    public function exploreUrl(): string
    {
        $items = $this->relationLoaded('items') ? $this->items : $this->items()->published()->get();

        return $items->count() === 1
            ? route('world.item', [$this->slug, $items->first()->id])
            : route('world.category', $this->slug);
    }
}