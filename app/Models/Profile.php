<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $fillable = [
        'user_id', 'full_name', 'professional_title', 'short_bio', 'about',
        'profile_image', 'about_image', 'email', 'location',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Dipakai di tampilan: $profile->profile_image_url
    // asset() mengikuti alamat yang sedang dibuka (localhost, kieporto.test, atau domain hosting),
    // jadi tidak ada alamat yang tertanam di kode.
    protected function profileImageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->profile_image ? asset('storage/' . $this->profile_image) : null);
    }

    protected function aboutImageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->about_image ? asset('storage/' . $this->about_image) : null);
    }
}