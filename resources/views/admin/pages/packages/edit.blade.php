@extends('layouts.admin')
@section('title', 'تعديل باقة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'تعديل: ' . $package->title_ar,
    'breadcrumb' => 'الباقات',
    'backUrl' => route('admin.packages.index'),
    'backLabel' => 'رجوع لكل الباقات',
])
<form action="{{ route('admin.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.pages.packages._form', ['package' => $package])
    <div class="form-actions mt-2">
        <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">تحديث</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
