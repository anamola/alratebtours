<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="logo footer-logo">
                    <img src="{{ asset('front/rateb/newlogo1.png') }}?v={{ @filemtime(public_path('front/rateb/newlogo1.png')) }}" alt="AL-RATEB Tours and Travel">
                </a>
                <p>
                    الراتب للسياحة — شركة متخصصة في السفر والسياحة بخبرة تتجاوز 15 عاماً.
                    نقدم أفضل الخدمات والباقات السياحية لأكثر من 50 دولة حول العالم.
                </p>
                <div class="footer-social">
                    <a href="https://wa.me/{{ $contact['whatsapp'] }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>روابط سريعة</h4>
                <a href="{{ route('home') }}">الرئيسية</a>
                <a href="{{ route('services.index') }}">الخدمات</a>
                <a href="{{ route('offers') }}">العروض الحصرية</a>
                <a href="{{ route('packages.index') }}">الوجهات السياحية</a>
                <a href="{{ route('about') }}">من نحن</a>
                <a href="{{ route('contact') }}">اتصل بنا</a>
            </div>
            <div class="footer-col">
                <h4>خدماتنا</h4>
                <a href="{{ route('services.show', 'flights') }}">حجز الطيران</a>
                <a href="{{ route('services.show', 'hotels') }}">حجز الفنادق</a>
                <a href="{{ route('services.show', 'visas') }}">التأشيرات</a>
                <a href="{{ route('services.show', 'honeymoon') }}">شهر العسل</a>
                <a href="{{ route('services.show', 'cruises') }}">الرحلات البحرية</a>
                <a href="{{ route('services.show', 'corporate') }}">سفر الشركات</a>
            </div>
            <div class="footer-col">
                <h4>تواصل معنا</h4>
                <p><i class="fas fa-phone"></i> <a href="tel:{{ $contact['phone_tel'] }}">{{ $contact['phone'] }}</a></p>
                <p><i class="fab fa-whatsapp"></i> <a href="https://wa.me/{{ $contact['whatsapp'] }}" target="_blank" rel="noopener">{{ $contact['phone'] }}</a></p>
                <p><i class="fas fa-envelope"></i> {{ $contact['email'] }}</p>
                <p><i class="fas fa-map-marker-alt"></i> <a href="https://www.google.com/maps/place/%D8%B3%D9%84%D9%81%D9%8A%D8%AA%E2%80%AD/@32.083639,35.176455,14z/data=!4m6!3m5!1s0x151d27b7e69fecff:0x37b8a0567622a0eb!8m2!3d32.085094!4d35.180832!16s%2Fm%2F0260yq_?hl=ar-EG&entry=ttu" target="_blank" rel="noopener" style="color:inherit;">سلفيت</a></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} الراتب للسياحة. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</footer>
