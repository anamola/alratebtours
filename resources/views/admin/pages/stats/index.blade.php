@extends('layouts.admin')
@section('title', 'الإحصائيات')

@section('content')
@php
    $sections = ['home' => 'الصفحة الرئيسية', 'about' => 'من نحن', 'corporate' => 'الشركات'];
    $tabsHtml = '<div class="admin-section-tabs">';
    foreach ($sections as $key => $label) {
        $active = $section === $key ? 'btn-primary' : 'btn-outline-primary';
        $tabsHtml .= '<a href="'.route('admin.stats.index', ['section' => $key]).'" class="btn btn-sm '.$active.'">'.$label.'</a> ';
    }
    $tabsHtml .= '</div>';
@endphp

@include('admin.includes.table-page-open', [
    'pageTitle' => 'إحصائيات — '.($sections[$section] ?? $section),
    'breadcrumb' => 'الإحصائيات',
    'createUrl' => auth('admin')->user()->canManage('stats') ? route('admin.stats.create', ['section' => $section]) : null,
    'createLabel' => 'إضافة إحصائية',
    'beforeTable' => $tabsHtml,
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="4" data-order-dir="asc" data-no-sort="5">
    <thead>
    <tr>
        <th>#</th>
        <th>الرقم</th>
        <th>العنوان</th>
        <th>وصف فرعي</th>
        <th>الترتيب</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($stats as $stat)
        <tr>
            <td>{{ $stat->id }}</td>
            <td><strong>{{ $stat->number }}</strong></td>
            <td>{{ $stat->label }}</td>
            <td>{{ $stat->sublabel ?? '—' }}</td>
            <td>{{ $stat->sort_order }}</td>
            <td>
                @if(auth('admin')->user()->canManage('stats'))
                <div class="admin-actions">
                    <a href="{{ route('admin.stats.edit', $stat) }}" class="btn btn-outline-primary btn-sm"><i class="la la-edit"></i> تعديل</a>
                    <form method="POST" action="{{ route('admin.stats.destroy', $stat) }}" onsubmit="return confirm('حذف الإحصائية؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="la la-trash"></i> حذف</button>
                    </form>
                </div>
                @else
                    <span class="text-muted">عرض فقط</span>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@include('admin.includes.table-page-close')
@endsection
