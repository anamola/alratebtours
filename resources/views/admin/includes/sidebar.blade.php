@php $admin = auth('admin')->user(); @endphp
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            @if($admin->canView('dashboard'))
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="la la-home"></i>
                    <span class="menu-title">الرئيسية</span>
                </a>
            </li>
            @endif

            @if($admin->canView('settings') || $admin->canView('slides'))
            <li class="nav-item">
                <a href="#">
                    <i class="la la-cog"></i>
                    <span class="menu-title">إعدادات الموقع</span>
                </a>
                <ul class="menu-content">
                    @if($admin->canView('settings'))
                        <li><a class="menu-item" href="{{ route('admin.settings.contact') }}">التواصل</a></li>
                        <li><a class="menu-item" href="{{ route('admin.settings.about') }}">من نحن</a></li>
                        <li><a class="menu-item" href="{{ route('admin.settings.sections') }}">أقسام الصفحة الرئيسية</a></li>
                    @endif
                    @if($admin->canView('slides'))
                        <li><a class="menu-item" href="{{ route('admin.slides.index') }}">سلايدر الرئيسية</a></li>
                    @endif
                </ul>
            </li>
            @endif

            @if($admin->canView('packages') || $admin->canView('trip_types') || $admin->canView('categories'))
            <li class="nav-item">
                <a href="#">
                    <i class="la la-suitcase"></i>
                    <span class="menu-title">الباقات السياحية</span>
                </a>
                <ul class="menu-content">
                    @if($admin->canView('packages'))
                        <li><a class="menu-item" href="{{ route('admin.packages.index') }}">عرض الكل</a></li>
                        @if($admin->canManage('packages'))
                            <li><a class="menu-item" href="{{ route('admin.packages.create') }}">إضافة باقة</a></li>
                        @endif
                    @endif
                    @if($admin->canView('trip_types'))
                        <li><a class="menu-item" href="{{ route('admin.trip-types.index') }}">أنواع الرحلات</a></li>
                    @endif
                    @if($admin->canView('categories'))
                        <li><a class="menu-item" href="{{ route('admin.categories.index') }}">فئات الباقات</a></li>
                    @endif
                </ul>
            </li>
            @endif

            @if($admin->canView('services') || $admin->canView('visas'))
            <li class="nav-item">
                <a href="#">
                    <i class="la la-briefcase"></i>
                    <span class="menu-title">الخدمات والتأشيرات</span>
                </a>
                <ul class="menu-content">
                    @if($admin->canView('services'))
                        <li><a class="menu-item" href="{{ route('admin.services.index') }}">الخدمات</a></li>
                    @endif
                    @if($admin->canView('visas'))
                        <li><a class="menu-item" href="{{ route('admin.visas.index') }}">دول التأشيرات</a></li>
                    @endif
                </ul>
            </li>
            @endif

            @if($admin->canView('stats') || $admin->canView('testimonials'))
            <li class="nav-item">
                <a href="#">
                    <i class="la la-bar-chart"></i>
                    <span class="menu-title">محتوى الصفحة الرئيسية</span>
                </a>
                <ul class="menu-content">
                    @if($admin->canView('stats'))
                        <li><a class="menu-item" href="{{ route('admin.stats.index', ['section' => 'home']) }}">إحصائيات الرئيسية</a></li>
                        <li><a class="menu-item" href="{{ route('admin.stats.index', ['section' => 'about']) }}">إحصائيات من نحن</a></li>
                        <li><a class="menu-item" href="{{ route('admin.stats.index', ['section' => 'corporate']) }}">إحصائيات الشركات</a></li>
                    @endif
                    @if($admin->canView('testimonials'))
                        <li><a class="menu-item" href="{{ route('admin.testimonials.index') }}">آراء العملاء</a></li>
                    @endif
                </ul>
            </li>
            @endif

            @if($admin->canView('messages'))
            <li class="nav-item">
                <a href="{{ route('admin.messages.index') }}">
                    <i class="la la-envelope"></i>
                    <span class="menu-title">رسائل التواصل</span>
                </a>
            </li>
            @endif

            @if($admin->canManage('admins'))
            <li class="nav-item">
                <a href="{{ route('admin.admins.index') }}">
                    <i class="la la-shield"></i>
                    <span class="menu-title">المشرفون والصلاحيات</span>
                </a>
            </li>
            @endif

            <li class="nav-item">
                <a href="{{ route('home') }}" target="_blank">
                    <i class="la la-external-link"></i>
                    <span class="menu-title">عرض الموقع</span>
                </a>
            </li>

        </ul>
    </div>
</div>
