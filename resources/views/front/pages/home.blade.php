@extends('front.layouts.rateb')

@section('title', 'الراتب للسياحة')

@section('content')

@php
    $heroSlides = isset($slides) && $slides->count() ? $slides : collect([
        (object)['title' => 'جزر المالديف', 'subtitle' => 'جنة استوائية على الأرض', 'description' => 'استمتع بالمياه الفيروزية الصافية والفيلات فوق الماء في أجمل جزر العالم.', 'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=1600&q=80', 'badge' => 'خبرة أكثر من 15 عاماً في السياحة والسفر'],
    ]);
@endphp

<section class="hero-slider" id="heroSlider">
    @foreach($heroSlides as $i => $slide)
        <div class="hero-slide {{ $i === 0 ? 'active' : '' }}" style="background-image:url('{{ $slide->image }}')">
            <div class="container hero-slide-content">
                @if($slide->badge)<span class="hero-badge"><i class="fas fa-award"></i> {{ $slide->badge }}</span>@endif
                <h1>{{ $slide->title }}</h1>
                <h2>{{ $slide->subtitle }}</h2>
                <p>{{ $slide->description }}</p>
                <div class="hero-btns">
                    <a href="{{ route('packages.index') }}" class="btn btn-gold">استكشف الوجهات</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light">تواصل معنا</a>
                </div>
            </div>
        </div>
    @endforeach

    <div class="hero-dots">
        @foreach($heroSlides as $i => $slide)
            <button class="hero-dot {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}" aria-label="Slide {{ $i+1 }}"></button>
        @endforeach
    </div>

    <div class="search-float">
        <h3><i class="fas fa-search"></i> ابحث عن رحلتك المثالية</h3>
        <form class="search-grid" action="{{ route('packages.index') }}" method="GET">
            <div class="search-field">
                <label>الوجهة</label>
                <select name="country">
                    <option value="">جميع الوجهات</option>
                    @foreach($countries as $country)
                        <option value="{{ $country }}">{{ $country }}</option>
                    @endforeach
                </select>
            </div>
            <div class="search-field">
                <label>نوع الرحلة</label>
                <select name="trip_type">
                    <option value="">جميع الأنواع</option>
                    @foreach($tripTypes as $type)
                        <option value="{{ $type->slug }}">{{ $type->name_ar }}</option>
                    @endforeach
                </select>
            </div>
            <div class="search-field">
                <label>الفئة</label>
                <select name="category">
                    <option value="">جميع الفئات</option>
                    @foreach($categories->take(10) as $cat)
                        <option value="{{ $cat->slug }}">{{ $cat->name_ar }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-gold"><i class="fas fa-search"></i> ابحث الآن</button>
        </form>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="stats-header">
            <span class="label">{{ $statsHeader['label'] ?? 'رحلات ناجحة +20,000' }}</span>
            <h2>{{ $statsHeader['title'] ?? 'أرقامنا تتحدث عن نجاحنا' }}</h2>
            <p>{{ $statsHeader['description'] ?? 'نفخر بثقة عملائنا وإنجازاتنا المتميزة في قطاع السياحة والسفر' }}</p>
        </div>
        <div class="stats-grid">
            @forelse($homeStats ?? [] as $stat)
                <div class="stat-card">
                    <div class="stat-number" @if(is_numeric(str_replace(['+', ','], '', $stat->number))) data-count="{{ (int) filter_var($stat->number, FILTER_SANITIZE_NUMBER_INT) }}" @endif>{{ is_numeric(str_replace(['+', ','], '', $stat->number)) ? '0' : $stat->number }}</div>
                    <h3>{{ $stat->label }}</h3>
                    @if($stat->sublabel)<p>{{ $stat->sublabel }}</p>@endif
                </div>
            @empty
                <div class="stat-card"><div class="stat-number" data-count="15000">0</div><h3>عميل سعيد</h3><p>خلال العام الماضي</p></div>
            @endforelse
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-header">
            <span class="section-label">ماذا نقدم</span>
            <h2>خدماتنا المتميزة</h2>
            <p>نقدم لكم مجموعة شاملة من الخدمات السياحية لضمان رحلة مريحة وممتعة</p>
        </div>
        <div class="services-grid">
            @forelse($homeServices ?? [] as $svc)
                <a href="{{ route('services.show', $svc->slug) }}" class="service-card" style="display:block;">
                    <div class="service-icon"><i class="{{ $svc->icon ?: 'fas fa-concierge-bell' }}"></i></div>
                    <h3>{{ $svc->title }}</h3>
                    <p>{{ $svc->short }}</p>
                    <span class="service-link">اعرف المزيد <i class="fas fa-arrow-left"></i></span>
                </a>
            @empty
                <a href="{{ route('services.index') }}" class="service-card" style="display:block;"><div class="service-icon"><i class="fas fa-th-large"></i></div><h3>جميع الخدمات</h3><p>تصفح خدماتنا</p></a>
            @endforelse
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="section-header">
            <span class="section-label">اكتشف العالم</span>
            <h2>أشهر الوجهات السياحية</h2>
            <p>وجهات مختارة بعناية لتناسب جميع الأذواق والميزانيات</p>
        </div>
        <div class="destinations-grid">
            @foreach($featuredPackages->take(5) as $i => $package)
                <a href="{{ route('packages.show', $package->slug) }}" class="dest-card {{ $i === 0 ? 'featured' : '' }}">
                    <img src="{{ $package->image }}" alt="{{ $package->title_ar }}" loading="lazy">
                    <div class="dest-overlay">
                        <div class="dest-badges">
                            @if($package->is_featured)<span class="dest-badge">الأكثر طلباً</span>@endif
                            @if($package->includes_flight)<span class="dest-badge">يشمل الطيران</span>@endif
                            <span class="dest-rating"><i class="fas fa-star"></i> 4.9</span>
                        </div>
                        <h3>{{ \Illuminate\Support\Str::limit($package->title_ar, 40) }}</h3>
                        <span class="country">{{ $package->country }}</span>
                        @if($package->price_from)
                            <span class="dest-price">من {{ number_format($package->price_from) }} {{ $package->currency }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
        <div style="text-align:center;margin-top:48px;">
            <a href="{{ route('packages.index') }}" class="btn btn-navy">عرض جميع الوجهات</a>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <img src="{{ $homeAbout['image'] ?? 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&q=80' }}" alt="الراتب للسياحة">
                @if(!empty($homeAbout['badge']))<div class="about-image-badge">{{ $homeAbout['badge'] }}</div>@endif
            </div>
            <div class="about-content">
                <span class="section-label">{{ $homeAbout['label'] ?? 'تعرف علينا' }}</span>
                <h2>{{ $homeAbout['title'] ?? 'من نحن؟' }}</h2>
                <h3>{{ $homeAbout['subtitle'] ?? 'شركة الراتب للسياحة والسفر' }}</h3>
                @if(!empty($homeAbout['intro1']))<p>{{ $homeAbout['intro1'] }}</p>@endif
                @if(!empty($homeAbout['intro2']))<p>{{ $homeAbout['intro2'] }}</p>@endif
                <div class="about-pillars">
                    @if(!empty($homeAbout['mission']))<div class="pillar"><h4>مهمتنا</h4><p>{{ $homeAbout['mission'] }}</p></div>@endif
                    @if(!empty($homeAbout['vision']))<div class="pillar"><h4>رؤيتنا</h4><p>{{ $homeAbout['vision'] }}</p></div>@endif
                </div>
                <div class="values-grid">
                    @foreach($aboutValues ?? ['الإخلاص','النزاهة','الجودة','المسؤولية'] as $value)
                        <div class="value-item"><i class="fas fa-check-circle"></i><br><span>{{ $value }}</span></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="section-header">
            <span class="section-label">{{ $testimonialsHeader['label'] ?? 'آراء العملاء' }}</span>
            <h2>{{ $testimonialsHeader['title'] ?? 'ماذا يقول عملاؤنا' }}</h2>
            <p>{{ $testimonialsHeader['description'] ?? 'أكثر من 15,000 عميل سعيد يثقون بنا' }}</p>
        </div>
        <div class="testimonials-grid">
            @forelse($testimonials ?? [] as $item)
                <div class="testimonial-card">
                    <div class="testimonial-stars">@for($s = 0; $s < ($item->rating ?? 5); $s++)<i class="fas fa-star"></i>@endfor</div>
                    <p>"{{ $item->content }}"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">{{ $item->avatar_letter ?: mb_substr($item->name, 0, 1) }}</div>
                        <div class="author-info"><strong>{{ $item->name }}</strong><span>{{ $item->role }}</span></div>
                    </div>
                </div>
            @empty
                <div class="testimonial-card"><p>لا توجد آراء بعد</p></div>
            @endforelse
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="corporate-section">
            <div class="corporate-content">
                <span class="section-label">{{ $corporate['label'] ?? 'للشركات والمؤسسات' }}</span>
                <h2>{{ $corporate['title'] ?? 'حلول سفر متكاملة للشركات' }}</h2>
                <p>{{ $corporate['description'] ?? '' }}</p>
                <ul class="corporate-features">
                    @foreach($corporate['features'] ?? [] as $feature)
                        <li><i class="fas fa-check"></i> {{ $feature }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('services.show', 'corporate') }}" class="btn btn-gold">{{ $corporate['button_text'] ?? 'تواصل مع قسم الشركات' }}</a>
            </div>
            <div class="corporate-stats">
                @forelse($corporateStats ?? [] as $stat)
                    <div class="corp-stat"><strong>{{ $stat->number }}</strong><span>{{ $stat->label }}</span></div>
                @empty
                    <div class="corp-stat"><strong>+100</strong><span>شركة شريكة</span></div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<section class="bg-light" id="contact">
    <div class="container">
        <div class="section-header">
            <span class="section-label">نحن هنا لخدمتك</span>
            <h2>{{ $contactPage['section_title'] ?? 'تواصل معنا' }}</h2>
            <p>{{ $contactPage['section_subtitle'] ?? 'فريقنا جاهز للإجابة على استفساراتكم ومساعدتكم في تخطيط رحلتكم القادمة' }}</p>
        </div>
        <div class="contact-section-grid">
            <div class="contact-info-cards">
                <div class="contact-info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div><h4>العنوان</h4><p>@if(!empty($contactPage['address_url']))<a href="{{ $contactPage['address_url'] }}" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;">@endif{{ $contactPage['address'] ?? 'سلفيت' }}@if(!empty($contactPage['address_url']))</a>@endif</p></div>
                </div>
                <div class="contact-info-item">
                    <i class="fas fa-phone"></i>
                    <div><h4>الهاتف</h4><p><a href="tel:{{ $contact['phone_tel'] ?? '' }}">{{ $contact['phone'] ?? '' }}</a></p></div>
                </div>
                <div class="contact-info-item">
                    <i class="fas fa-clock"></i>
                    <div><h4>ساعات العمل</h4><p>{{ $contactPage['hours'] ?? 'السبت - الخميس: 9 ص - 11 م | الجمعة: 4 م - 11 م' }}</p></div>
                </div>
            </div>
            <div class="contact-form-box">
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="form-group"><label>الاسم *</label><input type="text" name="name" required></div>
                        <div class="form-group"><label>رقم الجوال</label><input type="text" name="phone"></div>
                    </div>
                    <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email"></div>
                    <div class="form-group">
                        <label>نوع الخدمة</label>
                        <select name="subject">
                            <option value="">اختر الخدمة</option>
                            <option>حجز طيران</option>
                            <option>حجز فندق</option>
                            <option>باقة سياحية</option>
                            <option>تأشيرة</option>
                            <option>شهر عسل</option>
                            <option>سفر شركات</option>
                        </select>
                    </div>
                    <div class="form-group"><label>رسالتك *</label><textarea name="message" rows="4" required></textarea></div>
                    <button type="submit" class="btn btn-gold" style="width:100%;">إرسال الرسالة</button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hero slider
        var slides = document.querySelectorAll('.hero-slide');
        var dots = document.querySelectorAll('.hero-dot');
        var current = 0;
        function goTo(n) {
            slides[current].classList.remove('active');
            dots[current].classList.remove('active');
            current = n;
            slides[current].classList.add('active');
            dots[current].classList.add('active');
        }
        dots.forEach(function(dot) {
            dot.addEventListener('click', function() { goTo(parseInt(this.dataset.slide)); });
        });
        setInterval(function() { goTo((current + 1) % slides.length); }, 6000);

        // Header scroll
        var header = document.getElementById('siteHeader');
        window.addEventListener('scroll', function() {
            header.classList.toggle('scrolled', window.scrollY > 80);
        });

        // Counter animation
        var counted = false;
        function animateCounters() {
            if (counted) return;
            var stats = document.querySelector('.stats-section');
            if (!stats) return;
            var rect = stats.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                counted = true;
                document.querySelectorAll('.stat-number[data-count]').forEach(function(el) {
                    var target = parseInt(el.dataset.count);
                    var step = Math.ceil(target / 60);
                    var current = 0;
                    var timer = setInterval(function() {
                        current += step;
                        if (current >= target) { current = target; clearInterval(timer); }
                        el.textContent = current.toLocaleString('ar-EG') + '+';
                    }, 30);
                });
            }
        }
        window.addEventListener('scroll', animateCounters);
        animateCounters();
    });
</script>
@endsection
