@extends('layouts.admin')
@section('title', 'دول التأشيرات')

@section('content')
@include('admin.includes.table-page-open', [
    'pageTitle' => 'دول التأشيرات',
    'breadcrumb' => 'التأشيرات',
    'createUrl' => auth('admin')->user()->canManage('visas') ? route('admin.visas.create') : null,
    'createLabel' => 'إضافة دولة',
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="0" data-order-dir="asc" data-no-sort="6">
    <thead>
    <tr>
        <th>العلم</th>
        <th>الدولة</th>
        <th>النوع</th>
        <th>المدة</th>
        <th>الترتيب</th>
        <th>نشط</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($countries as $country)
        <tr>
            <td style="font-size:1.5rem;">{{ $country->flag }}</td>
            <td><strong>{{ $country->name }}</strong></td>
            <td>{{ $country->type }}</td>
            <td>{{ $country->days }}</td>
            <td>{{ $country->sort_order }}</td>
            <td>{!! $country->is_active ? '<span class="badge-status-yes">نعم</span>' : '<span class="badge-status-no">لا</span>' !!}</td>
            <td>
                @if(auth('admin')->user()->canManage('visas'))
                <div class="admin-actions">
                    <a href="{{ route('admin.visas.edit', $country) }}" class="btn btn-outline-primary btn-sm"><i class="la la-edit"></i> تعديل</a>
                    <form method="POST" action="{{ route('admin.visas.destroy', $country) }}" onsubmit="return confirm('حذف الدولة؟')">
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
