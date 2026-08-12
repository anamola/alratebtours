<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\PackageCategory;
use App\Models\TourPackage;
use App\Models\TripType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.pages.dashboard', [
            'stats' => [
                'packages' => TourPackage::count(),
                'categories' => PackageCategory::count(),
                'trip_types' => TripType::count(),
                'messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'latestPackages' => TourPackage::latest()->limit(5)->get(),
            'latestMessages' => ContactMessage::latest()->limit(5)->get(),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('get.admin.login');
    }
}
