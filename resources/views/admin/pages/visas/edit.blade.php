@extends('layouts.admin')
@section('title', 'تعديل دولة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'تعديل دولة',
    'breadcrumb' => 'التأشيرات',
    'backUrl' => route('admin.visas.index'),
    'backLabel' => 'رجوع لكل الدول',
])
<form method="POST" action="{{ route('admin.visas.update', $visa) }}">
    @csrf @method('PUT')
    @include('admin.pages.visas._form', ['visa' => $visa])
    <div class="form-actions mt-2">
        <a href="{{ route('admin.visas.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ</button>
    </div>
</form>
@include('admin.includes.form-page-close')
@endsection
