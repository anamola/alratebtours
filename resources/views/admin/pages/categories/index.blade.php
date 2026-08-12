@extends('layouts.admin')
@section('title', 'فئات الباقات')

@section('content')
@include('admin.includes.table-page-open', [
    'pageTitle' => 'فئات الباقات',
    'breadcrumb' => 'الفئات',
    'createUrl' => auth('admin')->user()->canManage('categories') ? route('admin.categories.create') : null,
    'createLabel' => 'إضافة فئة',
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="4" data-order-dir="asc" data-no-sort="5">
    <thead>
    <tr>
        <th>#</th>
        <th>الصورة</th>
        <th>الاسم</th>
        <th>عدد الرحلات</th>
        <th>الترتيب</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>@if($category->image)<img src="{{ $category->image }}" class="table-thumb" alt="">@else — @endif</td>
            <td><strong>{{ $category->name_ar }}</strong></td>
            <td>{{ $category->trip_count }}</td>
            <td>{{ $category->sort_order }}</td>
            <td>
                @if(auth('admin')->user()->canManage('categories'))
                <div class="admin-actions">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-outline-primary btn-sm"><i class="la la-edit"></i> تعديل</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" onsubmit="return confirm('حذف الفئة؟')">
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
