@extends('front.layouts.rateb')

@section('title', 'خدماتنا')
@section('meta_description', 'اكتشف جميع خدمات الراتب للسياحة: حجز طيران، فنادق، تأشيرات، شهر عسل، رحلات بحرية وسفر الشركات')

@section('content')

<section class="page-hero">
    <div class="container">
        <span class="section-label" style="color:var(--gold-light);">ماذا نقدم</span>
        <h1>خدماتنا المتميزة</h1>
        <p>حلول سفر متكاملة مصممة لتناسب كل رحلة وكل ميزانية</p>
    </div>
</section>

<section style="padding-top:60px;">
    <div class="container">
        <div class="services-showcase">
            @foreach($services as $service)
                <a href="{{ route('services.show', $service['slug']) }}" class="svc-card reveal">
                    <div class="svc-card-media" style="background-image:url('{{ $service['image'] }}')">
                        <span class="svc-badge">{{ $service['badge'] }}</span>
                    </div>
                    <div class="svc-card-body">
                        <div class="svc-icon"><i class="{{ $service['icon'] }}"></i></div>
                        <h3>{{ $service['title'] }}</h3>
                        <p>{{ $service['short'] }}</p>
                        <span class="svc-cta">اعرف المزيد <i class="fas fa-arrow-left"></i></span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="svc-cta-band">
    <div class="container svc-cta-band-inner">
        <div>
            <h2>محتاج مساعدة في اختيار الخدمة؟</h2>
            <p>فريق الراتب جاهز يرشدك للخيار الأنسب خلال دقائق</p>
        </div>
        <div class="svc-cta-actions">
            <a href="{{ route('contact') }}" class="btn btn-gold">تواصل معنا</a>
            <a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode('مرحباً، أريد الاستفسار عن خدماتكم') }}" target="_blank" class="btn btn-outline-light"><i class="fab fa-whatsapp"></i> واتساب</a>
        </div>
    </div>
</section>

@endsection
