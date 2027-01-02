<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Support\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use Publishable;

    protected $fillable = [
        'title', 'issuer', 'issue_date', 'certificate_number', 'file_path',
        'thumbnail_path', 'featured', 'status', 'sort_order',
    ];

    protected $casts = [
        'featured' => 'boolean',
    ];

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->file_path));
    }

    protected function thumbUrl(): Attribute
    {
        return Attribute::get(fn () => Media::thumbUrl($this->file_path));
    }
}