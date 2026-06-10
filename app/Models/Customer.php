<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // Table name (optional if following conventions)
    protected $table = 'customers';

    // Fillable attributes for mass assignment
    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
    ];
}
