<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use Publishable;

    // Laravel menganggap "education" tidak punya bentuk jamak, jadi nama tabel harus ditulis manual.
    protected $table = 'educations';

    protected $fillable = [
        'institution', 'major', 'degree', 'start_year', 'end_year',
        'description', 'sort_order', 'status',
    ];
}