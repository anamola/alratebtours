<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
    ],
    function () {
        Route::get('/', 'Front\HomeController@index')->name('home');
        Route::get('/packages', 'Front\PackageController@index')->name('packages.index');
        Route::get('/packages/category/{slug}', 'Front\PackageController@category')->name('packages.category');
        Route::get('/packages/{slug}', 'Front\PackageController@show')->name('packages.show');

        Route::get('/services', 'Front\ServiceController@index')->name('services.index');
        Route::get('/services/{slug}', 'Front\ServiceController@show')->name('services.show');
        Route::get('/offers', 'Front\ServiceController@offers')->name('offers');

        Route::get('/about', 'Front\PageController@about')->name('about');
        Route::get('/contact', 'Front\PageController@contact')->name('contact');
        Route::post('/contact', 'Front\PageController@contactStore')->name('contact.store');
    }
);
