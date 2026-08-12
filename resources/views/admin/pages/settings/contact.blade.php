@extends('layouts.admin')
@section('title', 'إعدادات التواصل')
@section('content')
<div class="app-content content"><div class="content-wrapper"><div class="content-header"><h3>إعدادات التواصل</h3></div>
<div class="content-body">@include('admin.includes.alerts.success')@include('admin.includes.alerts.errors')
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.settings.contact.update') }}">@csrf @method('PUT')
<h5>بيانات الاتصال العامة</h5>
<div class="row"><div class="col-md-6"><div class="form-group"><label>الهاتف *</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $contact['phone'] ?? '') }}" required></div></div>
<div class="col-md-6"><div class="form-group"><label>رابط tel *</label><input type="text" name="phone_tel" class="form-control" value="{{ old('phone_tel', $contact['phone_tel'] ?? '') }}" required></div></div></div>
<div class="row"><div class="col-md-6"><div class="form-group"><label>واتساب (بدون +) *</label><input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $contact['whatsapp'] ?? '') }}" required></div></div>
<div class="col-md-6"><div class="form-group"><label>البريد *</label><input type="email" name="email" class="form-control" value="{{ old('email', $contact['email'] ?? '') }}" required></div></div></div>
<hr><h5>صفحة التواصل / قسم التواصل</h5>
<div class="form-group"><label>العنوان</label><input type="text" name="address" class="form-control" value="{{ old('address', $contactPage['address'] ?? '') }}"></div>
<div class="form-group"><label>رابط الخريطة</label><input type="text" name="address_url" class="form-control" value="{{ old('address_url', $contactPage['address_url'] ?? '') }}"></div>
<div class="form-group"><label>ساعات العمل</label><input type="text" name="hours" class="form-control" value="{{ old('hours', $contactPage['hours'] ?? '') }}"></div>
<div class="form-group"><label>عنوان قسم التواصل</label><input type="text" name="section_title" class="form-control" value="{{ old('section_title', $contactPage['section_title'] ?? 'تواصل معنا') }}"></div>
<div class="form-group"><label>وصف قسم التواصل</label><textarea name="section_subtitle" class="form-control" rows="2">{{ old('section_subtitle', $contactPage['section_subtitle'] ?? '') }}</textarea></div>
@if(auth('admin')->user()->canManage('settings'))
<button class="btn btn-primary">حفظ</button>
@else
<p class="text-muted mb-0 mt-2">ليس لديك صلاحية تعديل الإعدادات (عرض فقط).</p>
@endif
</form></div></div></div></div></div>
@endsection
