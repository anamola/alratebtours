<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TourPackage;
use App\Models\VisaCountry;
use Illuminate\Support\Facades\Schema;

class ServiceController extends Controller
{
    protected function servicesMap(): array
    {
        if (Schema::hasTable('services')) {
            $services = Service::where('is_active', true)->orderBy('sort_order')->get();

            if ($services->isNotEmpty()) {
                return $services->mapWithKeys(fn (Service $s) => [$s->slug => $s->toPageArray()])->all();
            }
        }

        return config('rateb_services', []);
    }

    public function index()
    {
        $services = $this->servicesMap();

        return view('front.pages.services.index', compact('services'));
    }

    public function show(string $slug)
    {
        $services = $this->servicesMap();

        if (!isset($services[$slug])) {
            abort(404);
        }

        if ($slug === 'visas') {
            $visaCountries = Schema::hasTable('visa_countries')
                ? VisaCountry::where('is_active', true)->orderBy('sort_order')->get()
                : collect(config('rateb_visas', []));

            return view('front.pages.services.visas', [
                'visaCountries' => $visaCountries,
                'service' => $services['visas'],
            ]);
        }

        $service = $services[$slug];
        $related = collect($services)
            ->reject(fn ($s) => $s['slug'] === $slug)
            ->take(3)
            ->values();

        $packages = collect();
        if (!empty($service['packages_category'])) {
            $packages = TourPackage::query()
                ->where('is_active', true)
                ->whereHas('category', fn ($q) => $q->where('slug', $service['packages_category']))
                ->latest()
                ->take(6)
                ->get();
        } elseif (!empty($service['packages_trip_type'])) {
            $packages = TourPackage::query()
                ->where('is_active', true)
                ->whereHas('tripType', fn ($q) => $q->where('slug', $service['packages_trip_type']))
                ->latest()
                ->take(6)
                ->get();
        } elseif (!empty($service['link_packages'])) {
            $packages = TourPackage::query()
                ->where('is_active', true)
                ->where('is_featured', true)
                ->latest()
                ->take(6)
                ->get();
        }

        return view('front.pages.services.show', compact('service', 'related', 'packages', 'services'));
    }

    public function offers()
    {
        $packages = TourPackage::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->paginate(12);

        if ($packages->total() === 0) {
            $packages = TourPackage::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->paginate(12);
        }

        $offersPage = Schema::hasTable('site_settings')
            ? SiteSetting::getValue('offers_page', [])
            : [];

        return view('front.pages.services.offers', compact('packages', 'offersPage'));
    }
}
