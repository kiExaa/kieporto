<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Support\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorldItem extends Model
{
    use Publishable;

    protected $fillable = [
        'world_category_id', 'title', 'description', 'preview_image',
        'sort_order', 'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(WorldCategory::class, 'world_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(WorldImage::class)->orderBy('sort_order')->orderBy('id');
    }

    protected function previewUrl(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->preview_image));
    }

    protected function previewThumbUrl(): Attribute
    {
        return Attribute::get(fn () => Media::thumbUrl($this->preview_image));
    }
}