<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmsTables extends Migration
{
    public function up()
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('badge')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('site_stats', function (Blueprint $table) {
            $table->id();
            $table->string('section')->default('home');
            $table->string('number');
            $table->string('label');
            $table->string('sublabel')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->nullable();
            $table->text('content');
            $table->string('avatar_letter', 2)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('visa_countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->nullable();
            $table->string('days')->nullable();
            $table->string('flag', 10)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('nav_group')->default('other');
            $table->string('title');
            $table->text('short')->nullable();
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->string('badge')->nullable();
            $table->string('hero')->nullable();
            $table->text('intro')->nullable();
            $table->json('features')->nullable();
            $table->json('steps')->nullable();
            $table->json('faqs')->nullable();
            $table->string('cta')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('packages_category')->nullable();
            $table->string('packages_trip_type')->nullable();
            $table->boolean('link_packages')->default(false);
            $table->boolean('show_on_home')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('services');
        Schema::dropIfExists('visa_countries');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('site_stats');
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('site_settings');
    }
}
