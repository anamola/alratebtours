@extends('layouts.admin')
@section('title', 'أنواع الرحلات')

@section('content')
@include('admin.includes.table-page-open', [
    'pageTitle' => 'أنواع الرحلات',
    'breadcrumb' => 'أنواع الرحلات',
    'createUrl' => auth('admin')->user()->canManage('trip_types') ? route('admin.trip-types.create') : null,
    'createLabel' => 'إضافة نوع',
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="3" data-order-dir="asc" data-no-sort="4">
    <thead>
    <tr>
        <th>#</th>
        <th>الاسم</th>
        <th>Slug</th>
        <th>الترتيب</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($tripTypes as $type)
        <tr>
            <td>{{ $type->id }}</td>
            <td><strong>{{ $type->name_ar }}</strong></td>
            <td><code>{{ $type->slug }}</code></td>
            <td>{{ $type->sort_order }}</td>
            <td>
                @if(auth('admin')->user()->canManage('trip_types'))
                <div class="admin-actions">
                    <a href="{{ route('admin.trip-types.edit', $type) }}" class="btn btn-outline-primary btn-sm"><i class="la la-edit"></i> تعديل</a>
                    <form method="POST" action="{{ route('admin.trip-types.destroy', $type) }}" onsubmit="return confirm('حذف نوع الرحلة؟')">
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
