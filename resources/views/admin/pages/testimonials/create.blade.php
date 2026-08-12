@extends('layouts.admin')
@section('title', 'إضافة رأي')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إضافة رأي عميل',
    'breadcrumb' => 'آراء العملاء',
    'backUrl' => route('admin.testimonials.index'),
    'backLabel' => 'رجوع لكل الآراء',
])
<form method="POST" action="{{ route('admin.testimonials.store') }}">
    @csrf
    @include('admin.pages.testimonials._form')
    <div class="form-actions mt-2">
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
