@extends('layouts.admin')
@section('title', 'إضافة فئة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إضافة فئة',
    'breadcrumb' => 'الفئات',
    'backUrl' => route('admin.categories.index'),
    'backLabel' => 'رجوع لكل الفئات',
])
<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.pages.categories._form')
    <div class="form-actions mt-2">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
