@extends('layouts.admin')
@section('title', 'إضافة خدمة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إضافة خدمة',
    'breadcrumb' => 'الخدمات',
    'backUrl' => route('admin.services.index'),
    'backLabel' => 'رجوع لكل الخدمات',
])
<form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.pages.services._form')
    <div class="form-actions mt-2">
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
