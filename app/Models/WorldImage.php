<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorldImage extends Model
{
    protected $fillable = ['world_item_id', 'image_path', 'caption', 'sort_order'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(WorldItem::class, 'world_item_id');
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->image_path));
    }

    protected function thumbUrl(): Attribute
    {
        return Attribute::get(fn () => Media::thumbUrl($this->image_path));
    }
}