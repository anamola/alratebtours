@extends('layouts.admin')
@section('title', 'إضافة مشرف')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إضافة مشرف جديد',
    'breadcrumb' => 'المشرفون',
    'backUrl' => route('admin.admins.index'),
    'backLabel' => 'رجوع لكل المشرفين',
])
<form action="{{ route('admin.admins.store') }}" method="POST">
    @csrf
    @include('admin.pages.admins._form')
    <div class="form-actions mt-2">
        <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
