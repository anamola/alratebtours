@extends('layouts.admin')
@section('title', 'الباقات السياحية')

@section('content')
@include('admin.includes.table-page-open', [
    'pageTitle' => 'الباقات السياحية',
    'breadcrumb' => 'الباقات',
    'createUrl' => auth('admin')->user()->canManage('packages') ? route('admin.packages.create') : null,
    'createLabel' => 'إضافة باقة',
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="0" data-order-dir="desc" data-no-sort="8">
    <thead>
    <tr>
        <th>#</th>
        <th>الصورة</th>
        <th>اسم الباقة</th>
        <th>الفئة</th>
        <th>الدولة</th>
        <th>السعر</th>
        <th>مميز</th>
        <th>نشط</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($packages as $package)
        <tr>
            <td>{{ $package->id }}</td>
            <td>@if($package->image)<img src="{{ $package->image }}" class="table-thumb" alt="">@else — @endif</td>
            <td><strong>{{ $package->title_ar }}</strong></td>
            <td>{{ optional($package->category)->name_ar ?? '—' }}</td>
            <td>{{ $package->country ?? '—' }}</td>
            <td>{{ $package->price_from ? number_format($package->price_from) . ' ' . $package->currency : '—' }}</td>
            <td>{!! $package->is_featured ? '<span class="badge-status-yes">نعم</span>' : '<span class="badge-status-no">لا</span>' !!}</td>
            <td>{!! $package->is_active ? '<span class="badge-status-yes">نعم</span>' : '<span class="badge-status-no">لا</span>' !!}</td>
            <td>
                @if(auth('admin')->user()->canManage('packages'))
                <div class="admin-actions">
                    <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-outline-primary btn-sm"><i class="la la-edit"></i> تعديل</a>
                    <form method="POST" action="{{ route('admin.packages.destroy', $package->id) }}" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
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
