<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    // Table name (optional if following conventions)
    protected $table = 'movies';

    // Fillable attributes for mass assignment
    protected $fillable = [
        'title',
        'date',
        'description',
    ];
}
