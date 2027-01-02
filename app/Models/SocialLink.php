<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use Publishable;

    protected $fillable = ['platform', 'label', 'url', 'icon', 'sort_order', 'status'];
}