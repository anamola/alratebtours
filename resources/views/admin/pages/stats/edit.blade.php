@extends('layouts.admin')
@section('title', 'تعديل إحصائية')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'تعديل إحصائية',
    'breadcrumb' => 'الإحصائيات',
    'backUrl' => route('admin.stats.index', ['section' => $stat->section]),
    'backLabel' => 'رجوع للإحصائيات',
])
<form method="POST" action="{{ route('admin.stats.update', $stat) }}">
    @csrf @method('PUT')
    @include('admin.pages.stats._form', ['stat' => $stat])
    <div class="form-actions mt-2">
        <a href="{{ route('admin.stats.index', ['section' => $stat->section]) }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
