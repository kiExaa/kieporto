<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Support\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use Publishable;

    protected $fillable = [
        'title', 'slug', 'type', 'year', 'short_description', 'description',
        'problem', 'solution', 'features', 'technologies', 'role', 'result',
        'cover_image', 'project_url', 'github_url', 'status', 'featured', 'sort_order',
    ];

    protected $casts = [
        'featured' => 'boolean',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->cover_image));
    }

    protected function coverThumbUrl(): Attribute
    {
        return Attribute::get(fn () => Media::thumbUrl($this->cover_image));
    }

    // "PHP Native, MySQL, Bootstrap"  ->  ['PHP Native', 'MySQL', 'Bootstrap']
    public function technologyList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->technologies))));
    }

    // Satu fitur per baris  ->  daftar
    public function featureList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->features))));
    }
}