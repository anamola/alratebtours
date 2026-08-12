<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'الراتب للسياحة') | أفضل عروض السفر والرحلات السياحية</title>
    <meta name="description" content="@yield('meta_description', 'الراتب للسياحة - أفضل عروض السفر، بكجات سياحية، رحلات أوروبا وتركيا وشرق آسيا. أنت اختار برنامجك المفضل.')">
    <link rel="icon" href="{{ asset('front/rateb/newlogo1.png') }}?v={{ @filemtime(public_path('front/rateb/newlogo1.png')) }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('front/rateb/css/style.css') }}?v=3">
    @yield('styles')
</head>
<body>

@include('front.partials.header')

<main>
    @yield('content')
</main>

@include('front.partials.footer')

<a href="https://wa.me/{{ $contact['whatsapp'] }}?text={{ urlencode('مرحباً، أريد الاستفسار عن برنامج سياحي') }}" class="whatsapp-float" target="_blank" rel="noopener" aria-label="WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<script src="{{ asset('front/rateb/js/main.js') }}"></script>
@yield('scripts')
</body>
</html>
