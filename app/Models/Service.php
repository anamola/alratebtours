<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'slug', 'nav_group', 'title', 'short', 'icon', 'image', 'badge',
        'hero', 'intro', 'features', 'steps', 'faqs', 'cta', 'whatsapp',
        'packages_category', 'packages_trip_type', 'link_packages',
        'show_on_home', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'steps' => 'array',
        'faqs' => 'array',
        'link_packages' => 'boolean',
        'show_on_home' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function toPageArray(): array
    {
        return [
            'slug' => $this->slug,
            'nav_group' => $this->nav_group,
            'title' => $this->title,
            'short' => $this->short,
            'icon' => $this->icon,
            'image' => $this->image,
            'badge' => $this->badge,
            'hero' => $this->hero,
            'intro' => $this->intro,
            'features' => $this->features ?? [],
            'steps' => $this->steps ?? [],
            'faqs' => $this->faqs ?? [],
            'cta' => $this->cta,
            'whatsapp' => $this->whatsapp,
            'packages_category' => $this->packages_category,
            'packages_trip_type' => $this->packages_trip_type,
            'link_packages' => $this->link_packages,
        ];
    }
}
