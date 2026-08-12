@extends('layouts.admin')
@section('title', 'تعديل نوع رحلة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'تعديل نوع رحلة',
    'breadcrumb' => 'أنواع الرحلات',
    'backUrl' => route('admin.trip-types.index'),
    'backLabel' => 'رجوع لكل الأنواع',
])
<form method="POST" action="{{ route('admin.trip-types.update', $tripType) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.pages.trip-types._form', ['tripType' => $tripType])
    <div class="form-actions mt-2">
        <a href="{{ route('admin.trip-types.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
