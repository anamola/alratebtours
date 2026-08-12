@extends('front.layouts.rateb')

@section('title', 'العروض الحصرية')
@section('meta_description', 'عروض حصرية من الراتب للسياحة — أسعار مميزة على أفضل الوجهات السياحية')

@section('content')

<section class="svc-hero" style="background-image:url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1600&q=80')">
    <div class="container svc-hero-content">
        <span class="hero-badge"><i class="fas fa-tags"></i> لفترة محدودة</span>
        <h1>{{ $offersPage['title'] ?? 'العروض الحصرية' }}</h1>
        <p>{{ $offersPage['subtitle'] ?? 'باقات مختارة بعناية بأسعار تنافسية وتفاصيل مرتبة بالكامل' }}</p>
        <div class="hero-btns">
            <a href="#offers-list" class="btn btn-gold">تصفح العروض</a>
            <a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode('مرحباً، أريد عرضاً حصرياً') }}" target="_blank" class="btn btn-outline-light"><i class="fab fa-whatsapp"></i> اطلب عرضك</a>
        </div>
    </div>
</section>

<section style="padding:48px 0 0;">
    <div class="container">
        <div class="offer-highlights">
            @foreach($offersPage['highlights'] ?? [] as $hl)
                <div class="offer-hl"><i class="{{ $hl['icon'] ?? 'fas fa-star' }}"></i><div><strong>{{ $hl['title'] ?? '' }}</strong><span>{{ $hl['text'] ?? '' }}</span></div></div>
            @endforeach
        </div>
    </div>
</section>

<section id="offers-list" style="padding-top:48px;">
    <div class="container">
        <div class="section-header">
            <span class="section-label">اختر عرضك</span>
            <h2>أحدث العروض الحصرية</h2>
            <p>اضغط على العرض لمعرفة التفاصيل أو احجز مباشرة عبر واتساب</p>
        </div>

        @if($packages->count())
            <div class="packages-grid-page">
                @foreach($packages as $package)
                    <a href="{{ route('packages.show', $package->slug) }}" class="package-card-wg">
                        <div class="img-wrap">
                            <img src="{{ $package->image ?: 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&q=80' }}" alt="{{ $package->title_ar }}" loading="lazy">
                            <span class="package-tag-wg">عرض حصري</span>
                        </div>
                        <div class="package-body-wg">
                            <h3>{{ $package->title_ar }}</h3>
                            <div class="package-meta-wg">
                                @if($package->country)<span><i class="fas fa-map-marker-alt"></i> {{ $package->country }}</span>@endif
                                @if($package->duration_days)<span><i class="fas fa-clock"></i> {{ $package->duration_days }} أيام</span>@endif
                            </div>
                            @if($package->price_from)
                                <div class="package-price-wg">من {{ number_format($package->price_from) }} <small>{{ $package->currency ?: 'ر.س' }}</small></div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
            <div style="margin-top:40px;">{{ $packages->links() }}</div>
        @else
            <div class="contact-form-box" style="max-width:640px;margin:0 auto;text-align:center;">
                <h3 style="color:var(--navy);margin-bottom:12px;">العروض تُحدَّث باستمرار</h3>
                <p style="color:var(--gray-500);margin-bottom:24px;">تصفح الوجهات أو اطلب عرضاً مخصصاً حسب ميزانيتك</p>
                <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                    <a href="{{ route('packages.index') }}" class="btn btn-navy">الوجهات السياحية</a>
                    <a href="#offer-form" class="btn btn-gold">اطلب عرضاً خاصاً</a>
                </div>
            </div>
        @endif
    </div>
</section>

<section id="offer-form" class="bg-light" style="margin-top:60px;">
    <div class="container svc-form-grid">
        <div>
            <span class="section-label">عرض مخصص</span>
            <h2 style="color:var(--navy);font-weight:800;margin:8px 0 12px;">لم تجد ما يناسبك؟</h2>
            <p style="color:var(--gray-500);">أخبرنا بوجهتك وعدد المسافرين والميزانية، ونصمم لك عرضاً خاصاً خلال ساعات.</p>
        </div>
        <div class="contact-form-box">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            @endif
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <input type="hidden" name="subject" value="طلب عرض حصري">
                <div class="form-row">
                    <div class="form-group"><label>الاسم *</label><input type="text" name="name" value="{{ old('name') }}" required></div>
                    <div class="form-group"><label>الجوال *</label><input type="text" name="phone" value="{{ old('phone') }}" required></div>
                </div>
                <div class="form-group"><label>البريد</label><input type="email" name="email" value="{{ old('email') }}"></div>
                <div class="form-group">
                    <label>تفاصيل العرض المطلوب *</label>
                    <textarea name="message" rows="4" required placeholder="الوجهة، عدد الأشخاص، الميزانية التقريبية، تاريخ السفر...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn btn-gold" style="width:100%;"><i class="fas fa-paper-plane"></i> أرسل الطلب</button>
            </form>
        </div>
    </div>
</section>

@endsection
