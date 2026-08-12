<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\PackageCategory;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SiteStat;
use App\Models\Testimonial;
use App\Models\TourPackage;
use App\Models\TripType;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'tripTypes' => TripType::orderBy('sort_order')->get(),
            'categories' => PackageCategory::orderBy('sort_order')->get(),
            'featuredPackages' => TourPackage::where('is_featured', true)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->limit(8)
                ->get(),
            'countries' => TourPackage::whereNotNull('country')
                ->distinct()
                ->pluck('country'),
        ];

        if (Schema::hasTable('hero_slides')) {
            $data['slides'] = HeroSlide::where('is_active', true)->orderBy('sort_order')->get();
            $data['homeStats'] = SiteStat::where('section', 'home')->where('is_active', true)->orderBy('sort_order')->get();
            $data['homeServices'] = Service::where('is_active', true)->where('show_on_home', true)->orderBy('sort_order')->get();
            $data['testimonials'] = Testimonial::where('is_active', true)->orderBy('sort_order')->get();
            $data['corporateStats'] = SiteStat::where('section', 'corporate')->where('is_active', true)->orderBy('sort_order')->get();
            $data['statsHeader'] = SiteSetting::getValue('stats_header', []);
            $data['testimonialsHeader'] = SiteSetting::getValue('testimonials_header', []);
            $data['homeAbout'] = SiteSetting::getValue('home_about', []);
            $data['corporate'] = SiteSetting::getValue('corporate', []);
            $aboutData = SiteSetting::getValue('about', []);
            $data['aboutValues'] = $aboutData['values'] ?? ['الإخلاص', 'النزاهة', 'الجودة', 'المسؤولية'];
        }

        return view('front.pages.home', $data);
    }
}
