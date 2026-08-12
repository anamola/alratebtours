<?php

namespace App\Providers;

use App\Http\View\Composers\AdminHeaderComposer;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        $contact = config('rateb_contact');
        $contactPage = [];
        $navServices = collect();

        try {
            if (Schema::hasTable('site_settings')) {
                $contact = SiteSetting::contact();
                $contactPage = SiteSetting::getValue('contact_page', []);
            }
            if (Schema::hasTable('services')) {
                $navServices = Service::where('is_active', true)->orderBy('sort_order')->get();
            }
        } catch (\Throwable $e) {
            //
        }

        View::share(compact('contact', 'contactPage', 'navServices'));

        View::composer('admin.includes.header', AdminHeaderComposer::class);
    }
}
