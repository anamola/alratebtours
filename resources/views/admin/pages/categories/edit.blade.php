@extends('layouts.admin')
@section('title', 'تعديل فئة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'تعديل: ' . $category->name_ar,
    'breadcrumb' => 'الفئات',
    'backUrl' => route('admin.categories.index'),
    'backLabel' => 'رجوع لكل الفئات',
])
<form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.pages.categories._form', ['category' => $category])
    <div class="form-actions mt-2">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">تحديث</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
