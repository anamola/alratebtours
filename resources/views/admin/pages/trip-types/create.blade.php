@extends('layouts.admin')
@section('title', 'إضافة نوع رحلة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إضافة نوع رحلة',
    'breadcrumb' => 'أنواع الرحلات',
    'backUrl' => route('admin.trip-types.index'),
    'backLabel' => 'رجوع لكل الأنواع',
])
<form method="POST" action="{{ route('admin.trip-types.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.pages.trip-types._form')
    <div class="form-actions mt-2">
        <a href="{{ route('admin.trip-types.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
