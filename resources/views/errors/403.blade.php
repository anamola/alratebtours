<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>غير مصرح | الراتب للسياحة</title>
    <style>
        body{font-family:Tahoma,Arial,sans-serif;background:#f4f7fb;margin:0;display:flex;min-height:100vh;align-items:center;justify-content:center;color:#1f2a37}
        .box{background:#fff;border-radius:12px;padding:2.5rem;max-width:440px;text-align:center;box-shadow:0 10px 30px rgba(15,23,42,.08)}
        h1{margin:0 0 .5rem;font-size:1.6rem}
        p{margin:0 0 1.5rem;color:#64748b;line-height:1.7}
        a{display:inline-block;background:#0ea5e9;color:#fff;text-decoration:none;padding:.7rem 1.4rem;border-radius:8px}
    </style>
</head>
<body>
<div class="box">
    <h1>ليس لديك صلاحية</h1>
    <p>{{ $exception->getMessage() ?: 'لا يمكنك الوصول إلى هذه الصفحة حسب دورك في لوحة التحكم.' }}</p>
    <a href="{{ route('admin.dashboard') }}">العودة للرئيسية</a>
</div>
</body>
</html>
