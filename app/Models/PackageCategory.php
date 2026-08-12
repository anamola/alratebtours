<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageCategory extends Model
{
    protected $fillable = [
        'name_ar', 'name_en', 'slug', 'image', 'trip_count', 'sort_order',
    ];

    public function packages()
    {
        return $this->hasMany(TourPackage::class, 'category_id');
    }
}
