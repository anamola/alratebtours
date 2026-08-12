@extends('layouts.admin')
@section('title', 'تعديل خدمة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'تعديل خدمة',
    'breadcrumb' => 'الخدمات',
    'backUrl' => route('admin.services.index'),
    'backLabel' => 'رجوع لكل الخدمات',
])
<form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.pages.services._form', ['service' => $service])
    <div class="form-actions mt-2">
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
