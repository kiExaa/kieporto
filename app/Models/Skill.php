<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use Publishable;

    protected $fillable = ['name', 'category', 'description', 'sort_order', 'status'];

    // "MySQL, HeidiSQL"  ->  ['MySQL', 'HeidiSQL']
    public function names(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->name))));
    }
}