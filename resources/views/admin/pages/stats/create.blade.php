@extends('layouts.admin')
@section('title', 'إضافة إحصائية')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إضافة إحصائية',
    'breadcrumb' => 'الإحصائيات',
    'backUrl' => route('admin.stats.index', ['section' => $section]),
    'backLabel' => 'رجوع للإحصائيات',
])
<form method="POST" action="{{ route('admin.stats.store') }}">
    @csrf
    @include('admin.pages.stats._form', ['section' => $section])
    <div class="form-actions mt-2">
        <a href="{{ route('admin.stats.index', ['section' => $section]) }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
