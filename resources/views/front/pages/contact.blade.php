@extends('front.layouts.rateb')

@section('title', 'اتصل بنا')

@section('content')

<section class="page-hero">
    <div class="container">
        <span class="section-label" style="color:var(--gold-light);">نحن هنا لخدمتك</span>
        <h1>تواصل معنا</h1>
        <p>فريقنا جاهز لمساعدتك في تخطيط رحلتك القادمة</p>
    </div>
</section>

<section style="padding-top:60px;">
    <div class="container">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif

        <div class="contact-section-grid">
            <div class="contact-info-cards">
                <div class="contact-info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div><h4>العنوان</h4><p>@if(!empty($contactPage['address_url']))<a href="{{ $contactPage['address_url'] }}" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;">@endif{{ $contactPage['address'] ?? 'سلفيت' }}@if(!empty($contactPage['address_url']))</a>@endif</p></div>
                </div>
                <div class="contact-info-item">
                    <i class="fas fa-phone"></i>
                    <div><h4>الهاتف / واتساب</h4><p><a href="https://wa.me/{{ $contact['whatsapp'] }}" target="_blank" rel="noopener">{{ $contact['phone'] }}</a></p></div>
                </div>
                <div class="contact-info-item">
                    <i class="fas fa-envelope"></i>
                    <div><h4>البريد</h4><p>{{ $contact['email'] }}</p></div>
                </div>
                <div class="contact-info-item">
                    <i class="fas fa-clock"></i>
                    <div><h4>ساعات العمل</h4><p>{!! nl2br(e($contactPage['hours'] ?? 'السبت - الخميس: 9 ص - 11 م\nالجمعة: 4 م - 11 م')) !!}</p></div>
                </div>
            </div>

            <div class="contact-form-box">
                <h3 style="font-weight:800;color:var(--navy);margin-bottom:24px;">أرسل لنا رسالة</h3>
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="form-group"><label>الاسم *</label><input type="text" name="name" value="{{ old('name') }}" required></div>
                        <div class="form-group"><label>رقم الجوال</label><input type="text" name="phone" value="{{ old('phone') }}"></div>
                    </div>
                    <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" value="{{ old('email') }}"></div>
                    <div class="form-group">
                        <label>نوع الخدمة</label>
                        <select name="subject">
                            <option value="">اختر الخدمة</option>
                            <option {{ old('subject')=='حجز طيران'?'selected':'' }}>حجز طيران</option>
                            <option {{ old('subject')=='حجز فندق'?'selected':'' }}>حجز فندق</option>
                            <option {{ old('subject')=='باقة سياحية'?'selected':'' }}>باقة سياحية</option>
                            <option {{ old('subject')=='تأشيرة'?'selected':'' }}>تأشيرة</option>
                            <option {{ old('subject')=='شهر عسل'?'selected':'' }}>شهر عسل</option>
                            <option {{ old('subject')=='سفر شركات'?'selected':'' }}>سفر شركات</option>
                        </select>
                    </div>
                    <div class="form-group"><label>رسالتك *</label><textarea name="message" rows="5" required>{{ old('message') }}</textarea></div>
                    <button type="submit" class="btn btn-gold" style="width:100%;"><i class="fas fa-paper-plane"></i> إرسال الرسالة</button>
                </form>
            </div>
        </div>

        <div style="margin-top:48px;border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);">
            <iframe
                src="https://www.google.com/maps?q=32.085094,35.180832&hl=ar&z=14&output=embed"
                width="100%"
                height="360"
                style="border:0;display:block;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="موقعنا على الخريطة - سلفيت">
            </iframe>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>document.getElementById('siteHeader')?.classList.add('scrolled');</script>
@endsection
