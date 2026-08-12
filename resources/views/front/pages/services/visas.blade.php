@extends('front.layouts.rateb')

@section('title', 'خدمات التأشيرات')
@section('meta_description', 'استخراج التأشيرات لجميع الدول مع الراتب للسياحة — مراجعة مستندات ومتابعة حتى الإصدار')

@section('content')

<section class="svc-hero" style="background-image:url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=1600&q=80')">
    <div class="container svc-hero-content">
        <nav class="svc-breadcrumb">
            <a href="{{ route('home') }}">الرئيسية</a><span>/</span>
            <a href="{{ route('services.index') }}">الخدمات</a><span>/</span>
            <span>التأشيرات</span>
        </nav>
        <span class="hero-badge"><i class="fas fa-passport"></i> إجراءات ميسّرة</span>
        <h1>خدمات التأشيرات</h1>
        <p>نجهّز ملفك، نراجع المتطلبات، ونتابع طلبك حتى صدور القرار</p>
        <div class="hero-btns">
            <a href="#visa-form" class="btn btn-gold"><i class="fas fa-file-alt"></i> ابدأ طلبك الآن</a>
            <a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode('مرحباً، أريد الاستفسار عن تأشيرة') }}" target="_blank" class="btn btn-outline-light"><i class="fab fa-whatsapp"></i> واتساب</a>
        </div>
    </div>
</section>

<section class="svc-intro-section">
    <div class="container">
        <div class="section-header">
            <span class="section-label">أشهر الوجهات</span>
            <h2>تأشيرات الدول الأكثر طلباً</h2>
            <p>اختر الدولة وراسلنا لنبدأ تجهيز الملف فوراً</p>
        </div>
        <div class="visa-grid">
            @foreach($visaCountries as $country)
                <div class="visa-card">
                    <div class="visa-flag">{{ $country['flag'] }}</div>
                    <h3>{{ $country['name'] }}</h3>
                    <p class="visa-type">{{ $country['type'] }}</p>
                    <span class="visa-days"><i class="fas fa-clock"></i> {{ $country['days'] }}</span>
                    <a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode('مرحباً، أريد تأشيرة ' . $country['name']) }}" target="_blank" class="visa-wa">
                        اطلب عبر واتساب <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="section-header">
            <span class="section-label">لماذا نحن</span>
            <h2>مميزات خدمة التأشيرات</h2>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-clipboard-check"></i></div>
                <h3>مراجعة المستندات</h3>
                <p>نراجع أوراقك قبل التقديم لتقليل احتمالات النقص أو الرفض</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-user-tie"></i></div>
                <h3>مستشار متخصص</h3>
                <p>إرشاد واضح حسب نوع التأشيرة والوجهة والغرض من السفر</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-sync-alt"></i></div>
                <h3>متابعة مستمرة</h3>
                <p>تحديثات عبر واتساب حتى صدور القرار النهائي</p>
            </div>
        </div>
    </div>
</section>

<section id="visa-form" style="padding-top:60px;">
    <div class="container svc-form-grid">
        <div>
            <span class="section-label">نموذج طلب</span>
            <h2 style="color:var(--navy);font-weight:800;margin:8px 0 12px;">اطلب استشارة تأشيرة</h2>
            <p style="color:var(--gray-500);margin-bottom:24px;">املأ النموذج وسيتواصل معك فريقنا خلال وقت قصير</p>
            <ul class="svc-feature-list" style="color:var(--gray-700);">
                <li><i class="fas fa-check-circle" style="color:var(--gold);"></i> استشارة أولية مجانية</li>
                <li><i class="fas fa-check-circle" style="color:var(--gold);"></i> توضيح المتطلبات والمدة المتوقعة</li>
                <li><i class="fas fa-check-circle" style="color:var(--gold);"></i> متابعة حتى نهاية الإجراء</li>
            </ul>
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
                <input type="hidden" name="subject" value="طلب تأشيرة">
                <div class="form-row">
                    <div class="form-group"><label>الاسم *</label><input type="text" name="name" value="{{ old('name') }}" required></div>
                    <div class="form-group"><label>الجوال *</label><input type="text" name="phone" value="{{ old('phone') }}" required></div>
                </div>
                <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" value="{{ old('email') }}"></div>
                <div class="form-group">
                    <label>الدولة المطلوبة</label>
                    <select name="message_country" id="visaCountrySelect">
                        <option value="">اختر الدولة</option>
                        @foreach($visaCountries as $country)
                            <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                        @endforeach
                        <option value="أخرى">دولة أخرى</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>تفاصيل الطلب *</label>
                    <textarea name="message" id="visaMessage" rows="4" required placeholder="اكتب نوع التأشيرة، تاريخ السفر المتوقع، وأي ملاحظات...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn btn-gold" style="width:100%;"><i class="fas fa-paper-plane"></i> إرسال الطلب</button>
            </form>
        </div>
    </div>
</section>

<section class="svc-cta-band">
    <div class="container svc-cta-band-inner">
        <div>
            <h2>جاهز تبدأ ملف التأشيرة؟</h2>
            <p>تواصل مباشرة على واتساب {{ $contact['phone'] }}</p>
        </div>
        <div class="svc-cta-actions">
            <a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode('مرحباً، أريد الاستفسار عن تأشيرة') }}" target="_blank" class="btn btn-gold"><i class="fab fa-whatsapp"></i> واتساب</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-light">اتصل بنا</a>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
document.getElementById('visaCountrySelect')?.addEventListener('change', function () {
    var msg = document.getElementById('visaMessage');
    if (!msg || !this.value) return;
    if (!msg.value.trim()) {
        msg.value = 'أريد الاستفسار عن تأشيرة ' + this.value + '.\nتاريخ السفر المتوقع: \nملاحظات: ';
    }
});
</script>
@endsection
