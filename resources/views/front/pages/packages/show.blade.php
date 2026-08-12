@extends('front.layouts.rateb')

@section('title', $package->title_ar)

@section('content')

<section class="page-hero">
    <div class="container">
        <h1>{{ $package->title_ar }}</h1>
        @if($package->category)<p>{{ $package->category->name_ar }}</p>@endif
    </div>
</section>

<section style="padding-top:60px;">
    <div class="container">
        <div class="package-detail-wg">
            <div class="detail-gallery">
                <img src="{{ $package->image }}" alt="{{ $package->title_ar }}">
            </div>
            <div class="detail-box">
                @if($package->price_from)
                    <div class="package-price-wg" style="font-size:2rem;margin-bottom:20px;">
                        من {{ number_format($package->price_from) }} <small>{{ $package->currency }}</small>
                    </div>
                @endif
                <div class="detail-features">
                    @if($package->country)<div class="detail-feature"><i class="fas fa-map-marker-alt"></i> {{ $package->country }}</div>@endif
                    @if($package->duration_days)<div class="detail-feature"><i class="fas fa-clock"></i> {{ $package->duration_days }} أيام</div>@endif
                    @if($package->includes_flight)<div class="detail-feature"><i class="fas fa-plane"></i> يشمل الطيران</div>@endif
                    @if($package->tripType)<div class="detail-feature"><i class="fas fa-tag"></i> {{ $package->tripType->name_ar }}</div>@endif
                </div>
                <p style="color:var(--gray-500);line-height:1.9;margin-bottom:28px;">{{ $package->description_ar }}</p>
                <a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode('أريد الاستفسار عن: ' . $package->title_ar) }}" class="btn btn-gold" target="_blank" style="width:100%;margin-bottom:12px;">
                    <i class="fab fa-whatsapp"></i> احجز عبر واتساب
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-navy" style="width:100%;">
                    <i class="fas fa-envelope"></i> أرسل استفسار
                </a>
            </div>
        </div>

        @if($related->count())
            <div style="margin-top:80px;">
                <div class="section-header">
                    <span class="section-label">وجهات مشابهة</span>
                    <h2>قد يعجبك أيضاً</h2>
                </div>
                <div class="packages-grid-page">
                    @foreach($related as $item)
                        <a href="{{ route('packages.show', $item->slug) }}" class="package-card-wg">
                            <div class="img-wrap"><img src="{{ $item->image }}" alt="{{ $item->title_ar }}"></div>
                            <div class="package-body-wg">
                                <h3>{{ $item->title_ar }}</h3>
                                @if($item->price_from)
                                    <div class="package-price-wg">من {{ number_format($item->price_from) }} <small>{{ $item->currency }}</small></div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@endsection

@section('scripts')
<script>document.getElementById('siteHeader')?.classList.add('scrolled');</script>
@endsection
