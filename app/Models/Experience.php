<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use Publishable;

    protected $fillable = [
        'title', 'organization', 'location', 'start_date', 'end_date',
        'description', 'sort_order', 'status',
    ];
}