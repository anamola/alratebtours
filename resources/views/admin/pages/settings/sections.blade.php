@extends('layouts.admin')
@section('title', 'أقسام الموقع')
@section('content')
@php $highlights = $offersPage['highlights'] ?? []; @endphp
<div class="app-content content"><div class="content-wrapper"><div class="content-header"><h3>أقسام الصفحة الرئيسية + العروض</h3></div>
<div class="content-body">@include('admin.includes.alerts.success')
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.settings.sections.update') }}">@csrf @method('PUT')
<h5>عناوين قسم الإحصائيات</h5>
<div class="form-group"><label>التسمية</label><input type="text" name="stats_label" class="form-control" value="{{ old('stats_label', $statsHeader['label'] ?? '') }}"></div>
<div class="form-group"><label>العنوان</label><input type="text" name="stats_title" class="form-control" value="{{ old('stats_title', $statsHeader['title'] ?? '') }}"></div>
<div class="form-group"><label>الوصف</label><textarea name="stats_description" class="form-control" rows="2">{{ old('stats_description', $statsHeader['description'] ?? '') }}</textarea></div>
<hr><h5>عناوين آراء العملاء</h5>
<div class="form-group"><label>التسمية</label><input type="text" name="testimonials_label" class="form-control" value="{{ old('testimonials_label', $testimonialsHeader['label'] ?? '') }}"></div>
<div class="form-group"><label>العنوان</label><input type="text" name="testimonials_title" class="form-control" value="{{ old('testimonials_title', $testimonialsHeader['title'] ?? '') }}"></div>
<div class="form-group"><label>الوصف</label><textarea name="testimonials_description" class="form-control" rows="2">{{ old('testimonials_description', $testimonialsHeader['description'] ?? '') }}</textarea></div>
<hr><h5>قسم الشركات</h5>
<div class="form-group"><label>التسمية</label><input type="text" name="corporate_label" class="form-control" value="{{ old('corporate_label', $corporate['label'] ?? '') }}"></div>
<div class="form-group"><label>العنوان</label><input type="text" name="corporate_title" class="form-control" value="{{ old('corporate_title', $corporate['title'] ?? '') }}"></div>
<div class="form-group"><label>الوصف</label><textarea name="corporate_description" class="form-control" rows="2">{{ old('corporate_description', $corporate['description'] ?? '') }}</textarea></div>
<div class="form-group"><label>المميزات (سطر لكل ميزة)</label><textarea name="corporate_features" class="form-control" rows="4">{{ old('corporate_features', isset($corporate['features']) ? implode("\n", $corporate['features']) : '') }}</textarea></div>
<div class="form-group"><label>نص الزر</label><input type="text" name="corporate_button" class="form-control" value="{{ old('corporate_button', $corporate['button_text'] ?? '') }}"></div>
<hr><h5>صفحة العروض الحصرية</h5>
<div class="form-group"><label>العنوان</label><input type="text" name="offers_title" class="form-control" value="{{ old('offers_title', $offersPage['title'] ?? '') }}"></div>
<div class="form-group"><label>الوصف</label><input type="text" name="offers_subtitle" class="form-control" value="{{ old('offers_subtitle', $offersPage['subtitle'] ?? '') }}"></div>
@for($i = 0; $i < 4; $i++)
@php $h = $highlights[$i] ?? []; $n = $i + 1; @endphp
<div class="border p-2 mb-2"><strong>بطاقة {{ $n }}</strong>
<div class="row"><div class="col-md-4"><input type="text" name="offers_icon_{{ $n }}" class="form-control mb-1" placeholder="أيقونة" value="{{ old('offers_icon_'.$n, $h['icon'] ?? '') }}"></div>
<div class="col-md-4"><input type="text" name="offers_h{{ $n }}_title" class="form-control mb-1" placeholder="العنوان" value="{{ old('offers_h'.$n.'_title', $h['title'] ?? '') }}"></div>
<div class="col-md-4"><input type="text" name="offers_h{{ $n }}_text" class="form-control mb-1" placeholder="النص" value="{{ old('offers_h'.$n.'_text', $h['text'] ?? '') }}"></div></div></div>
@endfor
@if(auth('admin')->user()->canManage('settings'))
<button class="btn btn-primary">حفظ</button>
@else
<p class="text-muted mb-0 mt-2">ليس لديك صلاحية تعديل الإعدادات (عرض فقط).</p>
@endif
</form></div></div></div></div></div>
@endsection
