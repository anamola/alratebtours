<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::get('login', 'Front\LoginController@getLogin')->name('get.admin.login');
Route::post('login/store', 'Front\LoginController@loginStore')->name('admin.saveLogin');
Route::post('logout', 'Admin\DashboardController@logout')->name('admin.logout');

Route::group(['namespace' => 'Admin', 'middleware' => 'auth:admin'], function () {

    Route::get('/', 'DashboardController@index')
        ->middleware('admin.permission:dashboard')
        ->name('admin.dashboard');

    Route::get('header/stats', 'HeaderController@stats')->name('admin.header.stats');

    Route::get('profile', 'ProfileController@edit')->name('admin.profile.edit');
    Route::put('profile', 'ProfileController@update')->name('admin.profile.update');

    // —— الباقات ——
    Route::middleware('admin.permission:packages.view')->group(function () {
        Route::get('packages', 'TourPackageController@index')->name('admin.packages.index');
    });
    Route::middleware('admin.permission:packages')->group(function () {
        Route::get('packages/create', 'TourPackageController@create')->name('admin.packages.create');
        Route::post('packages', 'TourPackageController@store')->name('admin.packages.store');
        Route::get('packages/{package}/edit', 'TourPackageController@edit')->name('admin.packages.edit');
        Route::put('packages/{package}', 'TourPackageController@update')->name('admin.packages.update');
        Route::delete('packages/{package}', 'TourPackageController@destroy')->name('admin.packages.destroy');
    });

    // —— الفئات ——
    Route::middleware('admin.permission:categories.view')->group(function () {
        Route::get('categories', 'PackageCategoryController@index')->name('admin.categories.index');
    });
    Route::middleware('admin.permission:categories')->group(function () {
        Route::get('categories/create', 'PackageCategoryController@create')->name('admin.categories.create');
        Route::post('categories', 'PackageCategoryController@store')->name('admin.categories.store');
        Route::get('categories/{category}/edit', 'PackageCategoryController@edit')->name('admin.categories.edit');
        Route::put('categories/{category}', 'PackageCategoryController@update')->name('admin.categories.update');
        Route::delete('categories/{category}', 'PackageCategoryController@destroy')->name('admin.categories.destroy');
    });

    // —— أنواع الرحلات ——
    Route::middleware('admin.permission:trip_types.view')->group(function () {
        Route::get('trip-types', 'TripTypeController@index')->name('admin.trip-types.index');
    });
    Route::middleware('admin.permission:trip_types')->group(function () {
        Route::get('trip-types/create', 'TripTypeController@create')->name('admin.trip-types.create');
        Route::post('trip-types', 'TripTypeController@store')->name('admin.trip-types.store');
        Route::get('trip-types/{tripType}/edit', 'TripTypeController@edit')->name('admin.trip-types.edit');
        Route::put('trip-types/{tripType}', 'TripTypeController@update')->name('admin.trip-types.update');
        Route::delete('trip-types/{tripType}', 'TripTypeController@destroy')->name('admin.trip-types.destroy');
    });

    // —— السلايدر ——
    Route::middleware('admin.permission:slides.view')->group(function () {
        Route::get('slides', 'HeroSlideController@index')->name('admin.slides.index');
    });
    Route::middleware('admin.permission:slides')->group(function () {
        Route::get('slides/create', 'HeroSlideController@create')->name('admin.slides.create');
        Route::post('slides', 'HeroSlideController@store')->name('admin.slides.store');
        Route::get('slides/{slide}/edit', 'HeroSlideController@edit')->name('admin.slides.edit');
        Route::put('slides/{slide}', 'HeroSlideController@update')->name('admin.slides.update');
        Route::delete('slides/{slide}', 'HeroSlideController@destroy')->name('admin.slides.destroy');
    });

    // —— التأشيرات ——
    Route::middleware('admin.permission:visas.view')->group(function () {
        Route::get('visas', 'VisaCountryController@index')->name('admin.visas.index');
    });
    Route::middleware('admin.permission:visas')->group(function () {
        Route::get('visas/create', 'VisaCountryController@create')->name('admin.visas.create');
        Route::post('visas', 'VisaCountryController@store')->name('admin.visas.store');
        Route::get('visas/{visa}/edit', 'VisaCountryController@edit')->name('admin.visas.edit');
        Route::put('visas/{visa}', 'VisaCountryController@update')->name('admin.visas.update');
        Route::delete('visas/{visa}', 'VisaCountryController@destroy')->name('admin.visas.destroy');
    });

    // —— الخدمات ——
    Route::middleware('admin.permission:services.view')->group(function () {
        Route::get('services', 'ServicePageController@index')->name('admin.services.index');
    });
    Route::middleware('admin.permission:services')->group(function () {
        Route::get('services/create', 'ServicePageController@create')->name('admin.services.create');
        Route::post('services', 'ServicePageController@store')->name('admin.services.store');
        Route::get('services/{service}/edit', 'ServicePageController@edit')->name('admin.services.edit');
        Route::put('services/{service}', 'ServicePageController@update')->name('admin.services.update');
        Route::delete('services/{service}', 'ServicePageController@destroy')->name('admin.services.destroy');
        Route::patch('services/{service}/toggle', 'ServicePageController@toggle')->name('admin.services.toggle');
    });

    // —— آراء العملاء ——
    Route::middleware('admin.permission:testimonials.view')->group(function () {
        Route::get('testimonials', 'TestimonialController@index')->name('admin.testimonials.index');
    });
    Route::middleware('admin.permission:testimonials')->group(function () {
        Route::get('testimonials/create', 'TestimonialController@create')->name('admin.testimonials.create');
        Route::post('testimonials', 'TestimonialController@store')->name('admin.testimonials.store');
        Route::get('testimonials/{testimonial}/edit', 'TestimonialController@edit')->name('admin.testimonials.edit');
        Route::put('testimonials/{testimonial}', 'TestimonialController@update')->name('admin.testimonials.update');
        Route::delete('testimonials/{testimonial}', 'TestimonialController@destroy')->name('admin.testimonials.destroy');
    });

    // —— الإحصائيات ——
    Route::middleware('admin.permission:stats.view')->group(function () {
        Route::get('stats', 'SiteStatController@index')->name('admin.stats.index');
    });
    Route::middleware('admin.permission:stats')->group(function () {
        Route::get('stats/create', 'SiteStatController@create')->name('admin.stats.create');
        Route::post('stats', 'SiteStatController@store')->name('admin.stats.store');
        Route::get('stats/{stat}/edit', 'SiteStatController@edit')->name('admin.stats.edit');
        Route::put('stats/{stat}', 'SiteStatController@update')->name('admin.stats.update');
        Route::delete('stats/{stat}', 'SiteStatController@destroy')->name('admin.stats.destroy');
    });

    // —— الرسائل ——
    Route::middleware('admin.permission:messages.view')->group(function () {
        Route::get('messages', 'ContactMessageController@index')->name('admin.messages.index');
        Route::get('messages/{message}', 'ContactMessageController@show')->name('admin.messages.show');
    });
    Route::middleware('admin.permission:messages')->group(function () {
        Route::delete('messages/{message}', 'ContactMessageController@destroy')->name('admin.messages.destroy');
    });

    // —— إعدادات الموقع ——
    Route::middleware('admin.permission:settings.view')->group(function () {
        Route::get('settings/contact', 'SiteSettingController@contact')->name('admin.settings.contact');
        Route::get('settings/about', 'SiteSettingController@about')->name('admin.settings.about');
        Route::get('settings/sections', 'SiteSettingController@sections')->name('admin.settings.sections');
    });
    Route::middleware('admin.permission:settings')->group(function () {
        Route::put('settings/contact', 'SiteSettingController@updateContact')->name('admin.settings.contact.update');
        Route::put('settings/about', 'SiteSettingController@updateAbout')->name('admin.settings.about.update');
        Route::put('settings/sections', 'SiteSettingController@updateSections')->name('admin.settings.sections.update');
    });

    // —— حسابات المشرفين (مدير عام فقط) ——
    Route::middleware('admin.permission:admins')->group(function () {
        Route::resource('admins', 'AdminUserController')->names([
            'index' => 'admin.admins.index',
            'create' => 'admin.admins.create',
            'store' => 'admin.admins.store',
            'edit' => 'admin.admins.edit',
            'update' => 'admin.admins.update',
            'destroy' => 'admin.admins.destroy',
        ])->except(['show']);
    });
});
