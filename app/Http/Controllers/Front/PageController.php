<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Models\SiteStat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PageController extends Controller
{
    public function about()
    {
        $about = [];
        $aboutStats = collect();

        if (Schema::hasTable('site_settings')) {
            $about = SiteSetting::getValue('about', []);
            $aboutStats = Schema::hasTable('site_stats')
                ? SiteStat::where('section', 'about')->where('is_active', true)->orderBy('sort_order')->get()
                : collect();
        }

        return view('front.pages.about', compact('about', 'aboutStats'));
    }

    public function contact()
    {
        return view('front.pages.contact');
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ], [
            'name.required' => 'يرجى إدخال الاسم',
            'message.required' => 'يرجى كتابة رسالتك',
        ]);

        ContactMessage::create($request->only(['name', 'phone', 'email', 'subject', 'message']));

        return back()->with('success', 'تم إرسال رسالتك بنجاح، سنتواصل معك قريباً');
    }
}
