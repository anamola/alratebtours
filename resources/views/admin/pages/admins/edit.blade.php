@extends('layouts.admin')
@section('title', 'تعديل مشرف')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'تعديل مشرف: ' . $adminUser->name,
    'breadcrumb' => 'المشرفون',
    'backUrl' => route('admin.admins.index'),
    'backLabel' => 'رجوع لكل المشرفين',
])
<form action="{{ route('admin.admins.update', $adminUser->id) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.pages.admins._form', ['adminUser' => $adminUser])
    <div class="form-actions mt-2">
        <a href="{{ route('admin.admins.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">تحديث</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
