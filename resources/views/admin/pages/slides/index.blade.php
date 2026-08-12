@extends('layouts.admin')
@section('title', 'سلايدر الرئيسية')

@section('content')
@include('admin.includes.table-page-open', [
    'pageTitle' => 'سلايدر الرئيسية',
    'breadcrumb' => 'السلايدر',
    'createUrl' => auth('admin')->user()->canManage('slides') ? route('admin.slides.create') : null,
    'createLabel' => 'إضافة شريحة',
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="3" data-order-dir="asc" data-no-sort="5">
    <thead>
    <tr>
        <th>#</th>
        <th>الصورة</th>
        <th>العنوان</th>
        <th>الترتيب</th>
        <th>نشط</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($slides as $slide)
        <tr>
            <td>{{ $slide->id }}</td>
            <td>@if($slide->image)<img src="{{ $slide->image }}" class="table-thumb" alt="">@else — @endif</td>
            <td><strong>{{ $slide->title }}</strong><br><small class="text-muted">{{ $slide->subtitle }}</small></td>
            <td>{{ $slide->sort_order }}</td>
            <td>{!! $slide->is_active ? '<span class="badge-status-yes">نعم</span>' : '<span class="badge-status-no">لا</span>' !!}</td>
            <td>
                @if(auth('admin')->user()->canManage('slides'))
                <div class="admin-actions">
                    <a href="{{ route('admin.slides.edit', $slide) }}" class="btn btn-outline-primary btn-sm"><i class="la la-edit"></i> تعديل</a>
                    <form method="POST" action="{{ route('admin.slides.destroy', $slide) }}" onsubmit="return confirm('حذف الشريحة؟')">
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
