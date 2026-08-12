<div class="top-bar">
    <div class="container top-bar-inner">
        <div class="top-bar-links">
            <a href="mailto:{{ $contact['email'] ?? '' }}"><i class="fas fa-envelope"></i> {{ $contact['email'] ?? '' }}</a>
            <a href="tel:{{ $contact['phone_tel'] ?? '' }}"><i class="fas fa-phone"></i> {{ $contact['phone'] ?? '' }}</a>
            <a href="https://wa.me/{{ $contact['whatsapp'] ?? '' }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> واتساب</a>
        </div>
        <div class="top-bar-links">
            <a href="{{ $contactPage['address_url'] ?? 'https://www.google.com/maps/place/%D8%B3%D9%84%D9%81%D9%8A%D8%AA' }}" target="_blank" rel="noopener">
                <i class="fas fa-map-marker-alt"></i> {{ $contactPage['address'] ?? 'سلفيت' }}
            </a>
            <a href="{{ route('contact') }}" class="top-book-btn"><i class="fas fa-calendar-check"></i> احجز الآن</a>
        </div>
    </div>
</div>

<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('front/rateb/newlogo1.png') }}?v={{ @filemtime(public_path('front/rateb/newlogo1.png')) }}" alt="AL-RATEB Tours and Travel">
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>

            <div class="nav-item has-dropdown {{ request()->routeIs('services.*') && !in_array(optional(request()->route())->parameter('slug'), ['flights','hotels','honeymoon','global-markets','cruises'], true) ? 'active' : '' }}">
                <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.index') ? 'active' : '' }}">
                    الخدمات <i class="fas fa-chevron-down"></i>
                </a>
                <div class="nav-dropdown">
                    <a href="{{ route('services.index') }}"><i class="fas fa-th-large"></i> جميع الخدمات</a>
                    <a href="{{ route('services.show', 'packages') }}"><i class="fas fa-suitcase-rolling"></i> الباقات السياحية</a>
                    <a href="{{ route('services.show', 'visas') }}"><i class="fas fa-passport"></i> التأشيرات</a>
                    <a href="{{ route('services.show', 'corporate') }}"><i class="fas fa-briefcase"></i> سفر الشركات</a>
                    <a href="{{ route('services.show', 'flights') }}"><i class="fas fa-plane"></i> حجز الطيران</a>
                    <a href="{{ route('services.show', 'hotels') }}"><i class="fas fa-hotel"></i> حجز الفنادق</a>
                </div>
            </div>

            <a href="{{ route('offers') }}" class="{{ request()->routeIs('offers') ? 'active' : '' }}">العروض الحصرية</a>
            <a href="{{ route('services.show', 'corporate') }}" class="{{ optional(request()->route())->parameter('slug') === 'corporate' ? 'active' : '' }}">الشركات</a>
            <a href="{{ route('services.show', 'visas') }}" class="{{ optional(request()->route())->parameter('slug') === 'visas' ? 'active' : '' }}">التأشيرات</a>

            <div class="nav-item has-dropdown {{ in_array(optional(request()->route())->parameter('slug'), ['flights','hotels','honeymoon','global-markets','cruises'], true) ? 'active' : '' }}">
                <button type="button" class="nav-link dropdown-toggle {{ in_array(optional(request()->route())->parameter('slug'), ['flights','hotels','honeymoon','global-markets','cruises'], true) ? 'active' : '' }}">
                    خدمات أخرى <i class="fas fa-chevron-down"></i>
                </button>
                <div class="nav-dropdown">
                    <a href="{{ route('services.show', 'flights') }}"><i class="fas fa-plane"></i> حجز الطيران</a>
                    <a href="{{ route('services.show', 'hotels') }}"><i class="fas fa-hotel"></i> حجز الفنادق</a>
                    <a href="{{ route('services.show', 'honeymoon') }}"><i class="fas fa-heart"></i> شهر العسل</a>
                    <a href="{{ route('services.show', 'global-markets') }}"><i class="fas fa-shopping-bag"></i> الأسواق العالمية</a>
                    <a href="{{ route('services.show', 'cruises') }}"><i class="fas fa-ship"></i> الرحلات البحرية</a>
                </div>
            </div>

            <a href="{{ route('packages.index') }}" class="{{ request()->routeIs('packages.*') ? 'active' : '' }}">الوجهات</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">من نحن</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">اتصل بنا</a>
        </nav>

        <div class="header-actions">
            <a href="{{ route('contact') }}" class="btn btn-gold">احجز الآن</a>
            <button class="menu-toggle" aria-label="القائمة" aria-expanded="false"><i class="fas fa-bars"></i></button>
        </div>
    </div>
</header>
