@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('back/css-rtl/admin-login.css') }}?v=1">
<link rel="apple-touch-icon" href="{{ asset('front/rateb/newlogo1.png') }}">
<link rel="shortcut icon" href="{{ asset('front/rateb/newlogo1.png') }}">

<div class="admin-login-page" dir="rtl" lang="ar">
    <section class="admin-login-panel admin-login-brand">
        <div class="admin-login-brand-inner">
            <img
                class="admin-login-logo"
                src="{{ asset('front/rateb/newlogo1.png') }}?v={{ @filemtime(public_path('front/rateb/newlogo1.png')) }}"
                alt="الراتب للسياحة والسفر"
            >
            <h1>الراتب للسياحة والسفر</h1>
            <p>لوحة تحكم الموقع — إدارة الباقات، الخدمات، التأشيرات، والمحتوى</p>
            <div class="admin-login-features">
                <span><i class="fas fa-suitcase-rolling"></i> إدارة الباقات والعروض</span>
                <span><i class="fas fa-passport"></i> إدارة التأشيرات والخدمات</span>
                <span><i class="fas fa-cog"></i> تحكم كامل في محتوى الموقع</span>
            </div>
        </div>
    </section>

    <section class="admin-login-panel admin-login-form-wrap">
        <div class="admin-login-card">
            <h2>تسجيل الدخول</h2>
            <p class="admin-login-subtitle">أدخل بيانات حسابك للوصول إلى لوحة التحكم</p>

            @if($errors->any())
                <div class="admin-login-alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.saveLogin') }}" autocomplete="on">
                @csrf

                <div class="admin-login-field">
                    <label for="email">البريد الإلكتروني</label>
                    <div class="admin-login-input-wrap">
                        <i class="fas fa-envelope field-icon"></i>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', 'admin@admin.com') }}"
                            placeholder="admin@admin.com"
                            required
                            autofocus
                            autocomplete="email"
                        >
                    </div>
                    @error('email')
                        <span class="admin-login-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-login-field">
                    <label for="password">كلمة المرور</label>
                    <div class="admin-login-input-wrap">
                        <i class="fas fa-lock field-icon"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="admin-login-toggle-pass" id="togglePassword" aria-label="إظهار كلمة المرور">
                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="admin-login-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-login-options">
                    <label class="admin-login-remember">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>تذكرني</span>
                    </label>
                </div>

                <button type="submit" class="admin-login-submit">
                    <i class="fas fa-sign-in-alt"></i> دخول لوحة التحكم
                </button>
            </form>
        </div>
    </section>
</div>

<script>
(function () {
    var passwordInput = document.getElementById('password');
    var toggleBtn = document.getElementById('togglePassword');
    var toggleIcon = document.getElementById('togglePasswordIcon');

    if (!passwordInput || !toggleBtn) return;

    toggleBtn.addEventListener('click', function () {
        var isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        toggleIcon.classList.toggle('fa-eye', !isHidden);
        toggleIcon.classList.toggle('fa-eye-slash', isHidden);
        toggleBtn.setAttribute('aria-label', isHidden ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
    });
})();
</script>
@endsection
