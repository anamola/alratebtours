@extends('layouts.admin')
@section('title', 'إضافة دولة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إضافة دولة للتأشيرات',
    'breadcrumb' => 'التأشيرات',
    'backUrl' => route('admin.visas.index'),
    'backLabel' => 'رجوع لكل الدول',
])
<form method="POST" action="{{ route('admin.visas.store') }}">
    @csrf
    @include('admin.pages.visas._form')
    <div class="form-actions mt-2">
        <a href="{{ route('admin.visas.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
