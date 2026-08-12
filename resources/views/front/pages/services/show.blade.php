@extends('front.layouts.rateb')

@section('title', $service['title'])
@section('meta_description', $service['short'])

@section('content')

<section class="svc-hero" style="background-image:url('{{ $service['image'] }}')">
    <div class="container svc-hero-content">
        <nav class="svc-breadcrumb">
            <a href="{{ route('home') }}">الرئيسية</a>
            <span>/</span>
            <a href="{{ route('services.index') }}">الخدمات</a>
            <span>/</span>
            <span>{{ $service['title'] }}</span>
        </nav>
        <span class="hero-badge"><i class="{{ $service['icon'] }}"></i> {{ $service['badge'] }}</span>
        <h1>{{ $service['title'] }}</h1>
        <p>{{ $service['hero'] }}</p>
        <div class="hero-btns">
            <a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode($service['whatsapp']) }}" target="_blank" class="btn btn-gold">
                <i class="fab fa-whatsapp"></i> {{ $service['cta'] }}
            </a>
            <a href="{{ route('contact') }}" class="btn btn-outline-light">طلب استشارة</a>
        </div>
    </div>
</section>

<section class="svc-intro-section">
    <div class="container svc-intro-grid">
        <div class="svc-intro-text reveal">
            <span class="section-label">عن الخدمة</span>
            <h2>{{ $service['title'] }} باحترافية كاملة</h2>
            <p>{{ $service['intro'] }}</p>
            <div class="svc-trust-row">
                <div><strong>+15</strong><span>سنة خبرة</span></div>
                <div><strong>24/7</strong><span>دعم واتساب</span></div>
                <div><strong>50+</strong><span>دولة</span></div>
            </div>
        </div>
        <div class="svc-features-panel reveal">
            <h3>ماذا تشمل الخدمة؟</h3>
            <ul class="svc-feature-list">
                @foreach($service['features'] as $feature)
                    <li><i class="fas fa-check-circle"></i> {{ $feature }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="section-header">
            <span class="section-label">كيف نعمل</span>
            <h2>3 خطوات بسيطة</h2>
            <p>تجربة واضحة من أول استفسار حتى انطلاق الرحلة</p>
        </div>
        <div class="svc-steps">
            @foreach($service['steps'] as $i => $step)
                <div class="svc-step reveal" style="--delay:{{ $i * .1 }}s">
                    <div class="svc-step-num">{{ $i + 1 }}</div>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if($packages->isNotEmpty())
<section>
    <div class="container">
        <div class="section-header">
            <span class="section-label">مقترحات لك</span>
            <h2>باقات مرتبطة بهذه الخدمة</h2>
        </div>
        <div class="packages-grid-page">
            @foreach($packages as $package)
                <a href="{{ route('packages.show', $package->slug) }}" class="package-card-wg">
                    <div class="img-wrap">
                        <img src="{{ $package->image ?: 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&q=80' }}" alt="{{ $package->title_ar }}" loading="lazy">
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
    </div>
</section>
@endif

<section class="bg-light">
    <div class="container svc-faq-grid">
        <div>
            <span class="section-label">أسئلة شائعة</span>
            <h2>إجابات سريعة</h2>
            <p>إذا لم تجد سؤالك، تواصل معنا مباشرة وسنرد خلال وقت قصير.</p>
            <a href="{{ route('contact') }}" class="btn btn-navy" style="margin-top:20px;">اسأل مستشار السفر</a>
        </div>
        <div class="svc-faq-list">
            @foreach($service['faqs'] as $faq)
                <details class="svc-faq-item">
                    <summary>{{ $faq['q'] }} <i class="fas fa-plus"></i></summary>
                    <p>{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

@if($related->isNotEmpty())
<section>
    <div class="container">
        <div class="section-header">
            <span class="section-label">قد يعجبك أيضاً</span>
            <h2>خدمات أخرى</h2>
        </div>
        <div class="services-grid">
            @foreach($related as $item)
                <a href="{{ route('services.show', $item['slug']) }}" class="service-card" style="display:block;">
                    <div class="service-icon"><i class="{{ $item['icon'] }}"></i></div>
                    <h3>{{ $item['title'] }}</h3>
                    <p>{{ $item['short'] }}</p>
                    <span class="service-link">اعرف المزيد <i class="fas fa-arrow-left"></i></span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section id="service-form" class="bg-light">
    <div class="container svc-form-grid">
        <div>
            <span class="section-label">احجز الآن</span>
            <h2 style="color:var(--navy);font-weight:800;margin:8px 0 12px;">طلب خدمة: {{ $service['title'] }}</h2>
            <p style="color:var(--gray-500);margin-bottom:20px;">أرسل طلبك وسنتواصل معك لتأكيد التفاصيل والأسعار.</p>
            <a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode($service['whatsapp']) }}" target="_blank" class="btn btn-navy"><i class="fab fa-whatsapp"></i> أو تواصل واتساب</a>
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
                <input type="hidden" name="subject" value="{{ $service['title'] }}">
                <div class="form-row">
                    <div class="form-group"><label>الاسم *</label><input type="text" name="name" value="{{ old('name') }}" required></div>
                    <div class="form-group"><label>الجوال *</label><input type="text" name="phone" value="{{ old('phone') }}" required></div>
                </div>
                <div class="form-group"><label>البريد</label><input type="email" name="email" value="{{ old('email') }}"></div>
                <div class="form-group">
                    <label>تفاصيل الطلب *</label>
                    <textarea name="message" rows="4" required placeholder="اكتب تفاصيل طلبك...">{{ old('message', $service['whatsapp']) }}</textarea>
                </div>
                <button type="submit" class="btn btn-gold" style="width:100%;"><i class="fas fa-paper-plane"></i> إرسال الطلب</button>
            </form>
        </div>
    </div>
</section>

<section class="svc-cta-band">
    <div class="container svc-cta-band-inner">
        <div>
            <h2>{{ $service['cta'] }}</h2>
            <p>تواصل معنا الآن عبر واتساب {{ $contact['phone'] }}</p>
        </div>
        <div class="svc-cta-actions">
            <a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode($service['whatsapp']) }}" target="_blank" class="btn btn-gold"><i class="fab fa-whatsapp"></i> واتساب</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-light">نموذج التواصل</a>
        </div>
    </div>
</section>

@endsection
