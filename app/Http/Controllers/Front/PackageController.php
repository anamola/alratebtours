<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\PackageCategory;
use App\Models\TourPackage;
use App\Models\TripType;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = TourPackage::with(['category', 'tripType'])
            ->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('trip_type')) {
            $query->whereHas('tripType', function ($q) use ($request) {
                $q->where('slug', $request->trip_type);
            });
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        return view('front.pages.packages.index', [
            'packages' => $query->orderBy('sort_order')->paginate(12),
            'categories' => PackageCategory::orderBy('sort_order')->get(),
            'tripTypes' => TripType::orderBy('sort_order')->get(),
            'countries' => TourPackage::whereNotNull('country')->distinct()->pluck('country'),
            'filters' => $request->only(['category', 'trip_type', 'country']),
        ]);
    }

    public function category($slug)
    {
        $category = PackageCategory::where('slug', $slug)->firstOrFail();

        return view('front.pages.packages.index', [
            'packages' => TourPackage::with(['category', 'tripType'])
                ->where('category_id', $category->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->paginate(12),
            'categories' => PackageCategory::orderBy('sort_order')->get(),
            'tripTypes' => TripType::orderBy('sort_order')->get(),
            'countries' => TourPackage::whereNotNull('country')->distinct()->pluck('country'),
            'filters' => ['category' => $slug],
            'activeCategory' => $category,
        ]);
    }

    public function show($slug)
    {
        $package = TourPackage::with(['category', 'tripType'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = TourPackage::where('category_id', $package->category_id)
            ->where('id', '!=', $package->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        return view('front.pages.packages.show', compact('package', 'related'));
    }
}
