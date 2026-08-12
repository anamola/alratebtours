@extends('layouts.admin')
@section('title', 'إضافة شريحة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إضافة شريحة',
    'breadcrumb' => 'السلايدر',
    'backUrl' => route('admin.slides.index'),
    'backLabel' => 'رجوع لكل الشرائح',
])
<form method="POST" action="{{ route('admin.slides.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.pages.slides._form')
    <div class="form-actions mt-2">
        <a href="{{ route('admin.slides.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
