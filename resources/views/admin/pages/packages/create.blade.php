@extends('layouts.admin')
@section('title', 'إضافة باقة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إضافة باقة سياحية',
    'breadcrumb' => 'الباقات',
    'backUrl' => route('admin.packages.index'),
    'backLabel' => 'رجوع لكل الباقات',
])
<form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.pages.packages._form')
    <div class="form-actions mt-2">
        <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
