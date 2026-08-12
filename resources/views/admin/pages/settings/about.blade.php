@extends('layouts.admin')
@section('title', 'من نحن')
@section('content')
<div class="app-content content"><div class="content-wrapper"><div class="content-header"><h3>صفحة من نحن + قسم الرئيسية</h3></div>
<div class="content-body">@include('admin.includes.alerts.success')
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.settings.about.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
<h5>صفحة من نحن</h5>
<div class="form-group"><label>العنوان *</label><input type="text" name="about_title" class="form-control" value="{{ old('about_title', $about['title'] ?? '') }}" required></div>
<div class="form-group"><label>العنوان الفرعي</label><input type="text" name="about_subtitle" class="form-control" value="{{ old('about_subtitle', $about['subtitle'] ?? '') }}"></div>
<div class="form-group"><label>فقرة 1</label><textarea name="about_intro1" class="form-control" rows="3">{{ old('about_intro1', $about['intro1'] ?? '') }}</textarea></div>
<div class="form-group"><label>فقرة 2</label><textarea name="about_intro2" class="form-control" rows="3">{{ old('about_intro2', $about['intro2'] ?? '') }}</textarea></div>
<div class="row"><div class="col-md-6"><div class="form-group"><label>المهمة</label><textarea name="about_mission" class="form-control" rows="2">{{ old('about_mission', $about['mission'] ?? '') }}</textarea></div></div>
<div class="col-md-6"><div class="form-group"><label>الرؤية</label><textarea name="about_vision" class="form-control" rows="2">{{ old('about_vision', $about['vision'] ?? '') }}</textarea></div></div></div>
<div class="form-group"><label>القيم (سطر لكل قيمة)</label><textarea name="about_values" class="form-control" rows="4">{{ old('about_values', isset($about['values']) ? implode("\n", $about['values']) : '') }}</textarea></div>
<div class="form-group"><label>صورة (رابط)</label><input type="text" name="about_image" class="form-control" value="{{ old('about_image', $about['image'] ?? '') }}"></div>
<div class="form-group"><label>رفع صورة</label><input type="file" name="about_image_file" class="form-control" accept="image/*"></div>
<div class="form-group"><label>شارة الصورة</label><input type="text" name="about_badge" class="form-control" value="{{ old('about_badge', $about['badge'] ?? '') }}"></div>
<hr><h5>قسم «من نحن» في الصفحة الرئيسية</h5>
<div class="form-group"><label>التسمية</label><input type="text" name="home_about_label" class="form-control" value="{{ old('home_about_label', $homeAbout['label'] ?? '') }}"></div>
<div class="form-group"><label>العنوان</label><input type="text" name="home_about_title" class="form-control" value="{{ old('home_about_title', $homeAbout['title'] ?? '') }}"></div>
<div class="form-group"><label>العنوان الفرعي</label><input type="text" name="home_about_subtitle" class="form-control" value="{{ old('home_about_subtitle', $homeAbout['subtitle'] ?? '') }}"></div>
<div class="form-group"><label>فقرة 1</label><textarea name="home_about_intro1" class="form-control" rows="2">{{ old('home_about_intro1', $homeAbout['intro1'] ?? '') }}</textarea></div>
<div class="form-group"><label>فقرة 2</label><textarea name="home_about_intro2" class="form-control" rows="2">{{ old('home_about_intro2', $homeAbout['intro2'] ?? '') }}</textarea></div>
<div class="row"><div class="col-md-6"><div class="form-group"><label>المهمة</label><textarea name="home_about_mission" class="form-control" rows="2">{{ old('home_about_mission', $homeAbout['mission'] ?? '') }}</textarea></div></div>
<div class="col-md-6"><div class="form-group"><label>الرؤية</label><textarea name="home_about_vision" class="form-control" rows="2">{{ old('home_about_vision', $homeAbout['vision'] ?? '') }}</textarea></div></div></div>
<div class="form-group"><label>صورة (رابط)</label><input type="text" name="home_about_image" class="form-control" value="{{ old('home_about_image', $homeAbout['image'] ?? '') }}"></div>
<div class="form-group"><label>رفع صورة</label><input type="file" name="home_about_image_file" class="form-control" accept="image/*"></div>
<div class="form-group"><label>شارة</label><input type="text" name="home_about_badge" class="form-control" value="{{ old('home_about_badge', $homeAbout['badge'] ?? '') }}"></div>
@if(auth('admin')->user()->canManage('settings'))
<button class="btn btn-primary">حفظ</button>
@else
<p class="text-muted mb-0 mt-2">ليس لديك صلاحية تعديل الإعدادات (عرض فقط).</p>
@endif
</form></div></div></div></div></div>
@endsection
