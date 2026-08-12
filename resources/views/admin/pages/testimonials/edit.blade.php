@extends('layouts.admin')
@section('title', 'تعديل رأي')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'تعديل رأي عميل',
    'breadcrumb' => 'آراء العملاء',
    'backUrl' => route('admin.testimonials.index'),
    'backLabel' => 'رجوع لكل الآراء',
])
<form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}">
    @csrf @method('PUT')
    @include('admin.pages.testimonials._form', ['testimonial' => $testimonial])
    <div class="form-actions mt-2">
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
