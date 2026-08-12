@extends('layouts.admin')
@section('title', 'عرض رسالة')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'رسالة من: ' . $message->name,
    'breadcrumb' => 'الرسائل',
    'backUrl' => route('admin.messages.index'),
    'backLabel' => 'رجوع لكل الرسائل',
])
<p><strong>الاسم:</strong> {{ $message->name }}</p>
<p><strong>الهاتف:</strong> {{ $message->phone ?? '—' }}</p>
<p><strong>البريد:</strong> {{ $message->email ?? '—' }}</p>
<p><strong>الموضوع:</strong> {{ $message->subject ?? '—' }}</p>
<p><strong>التاريخ:</strong> {{ $message->created_at->format('Y-m-d H:i') }}</p>
<hr>
<p><strong>الرسالة:</strong></p>
<p>{{ $message->message }}</p>
<div class="form-actions mt-2">
    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع لكل الرسائل</a>
</div>
@include('admin.includes.form-page-close')
@endsection
