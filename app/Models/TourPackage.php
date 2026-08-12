<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model
{
    protected $fillable = [
        'category_id', 'trip_type_id', 'title_ar', 'title_en', 'slug',
        'description_ar', 'description_en', 'image', 'country', 'duration_days',
        'price_from', 'currency', 'includes_flight', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'includes_flight' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price_from' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(PackageCategory::class, 'category_id');
    }

    public function tripType()
    {
        return $this->belongsTo(TripType::class);
    }
}
