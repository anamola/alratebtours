<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaCountry extends Model
{
    protected $fillable = [
        'name', 'type', 'days', 'flag', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
