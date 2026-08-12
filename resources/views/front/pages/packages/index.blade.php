@extends('front.layouts.rateb')

@section('title', isset($activeCategory) ? $activeCategory->name_ar : 'الوجهات السياحية')

@section('content')

<section class="page-hero">
    <div class="container">
        <span class="section-label" style="color:var(--gold-light);">اكتشف العالم</span>
        <h1>{{ isset($activeCategory) ? $activeCategory->name_ar : 'الوجهات السياحية' }}</h1>
        <p>وجهات مختارة بعناية لتناسب جميع الأذواق والميزانيات</p>
    </div>
</section>

<section style="padding-top:60px;">
    <div class="container">
        <div class="search-float" style="position:relative;bottom:auto;transform:none;left:auto;width:100%;margin-bottom:48px;">
            <form class="search-grid" action="{{ route('packages.index') }}" method="GET">
                <div class="search-field">
                    <label>الفئة</label>
                    <select name="category">
                        <option value="">جميع الفئات</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ ($filters['category'] ?? '') == $cat->slug ? 'selected' : '' }}>{{ $cat->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="search-field">
                    <label>نوع الرحلة</label>
                    <select name="trip_type">
                        <option value="">جميع الأنواع</option>
                        @foreach($tripTypes as $type)
                            <option value="{{ $type->slug }}" {{ ($filters['trip_type'] ?? '') == $type->slug ? 'selected' : '' }}>{{ $type->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="search-field">
                    <label>الوجهة</label>
                    <select name="country">
                        <option value="">جميع الدول</option>
                        @foreach($countries as $country)
                            <option value="{{ $country }}" {{ ($filters['country'] ?? '') == $country ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-gold"><i class="fas fa-search"></i> ابحث</button>
            </form>
        </div>

        @if($packages->count())
            <div class="packages-grid-page">
                @foreach($packages as $package)
                    <a href="{{ route('packages.show', $package->slug) }}" class="package-card-wg">
                        <div class="img-wrap">
                            <img src="{{ $package->image }}" alt="{{ $package->title_ar }}" loading="lazy">
                            @if($package->includes_flight)
                                <span class="package-tag-wg"><i class="fas fa-plane"></i> يشمل الطيران</span>
                            @endif
                        </div>
                        <div class="package-body-wg">
                            <h3>{{ $package->title_ar }}</h3>
                            <div class="package-meta-wg">
                                @if($package->country)<span><i class="fas fa-map-marker-alt"></i> {{ $package->country }}</span>@endif
                                @if($package->duration_days)<span><i class="fas fa-clock"></i> {{ $package->duration_days }} أيام</span>@endif
                            </div>
                            @if($package->price_from)
                                <div class="package-price-wg">من {{ number_format($package->price_from) }} <small>{{ $package->currency }}</small></div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
            <div style="margin-top:48px;">{{ $packages->appends($filters)->links() }}</div>
        @else
            <div style="text-align:center;padding:80px 0;">
                <i class="fas fa-globe" style="font-size:64px;color:var(--gray-200);margin-bottom:20px;"></i>
                <h3 style="color:var(--navy);">لا توجد باقات مطابقة</h3>
                <p style="color:var(--gray-500);margin:12px 0 24px;">جرب تغيير معايير البحث</p>
                <a href="{{ route('packages.index') }}" class="btn btn-navy">عرض جميع الوجهات</a>
            </div>
        @endif
    </div>
</section>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var header = document.getElementById('siteHeader');
        if (header) { header.classList.add('scrolled'); }
    });
</script>
@endsection
