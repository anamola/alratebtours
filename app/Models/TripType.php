<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripType extends Model
{
    protected $fillable = [
        'name_ar', 'name_en', 'slug', 'icon', 'image', 'description_ar', 'sort_order',
    ];

    public function packages()
    {
        return $this->hasMany(TourPackage::class);
    }
}
