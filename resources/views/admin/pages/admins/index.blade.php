@extends('layouts.admin')
@section('title', 'حسابات المشرفين')

@section('content')
@include('admin.includes.table-page-open', [
    'pageTitle' => 'حسابات المشرفين والصلاحيات',
    'breadcrumb' => 'المشرفون',
    'createUrl' => route('admin.admins.create'),
    'createLabel' => 'إضافة مشرف',
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="0" data-order-dir="asc" data-no-sort="6">
    <thead>
    <tr>
        <th>#</th>
        <th>الاسم</th>
        <th>البريد</th>
        <th>اسم المستخدم</th>
        <th>الدور</th>
        <th>الحالة</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($admins as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td><strong>{{ $item->name }}</strong></td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->username }}</td>
            <td><span class="badge badge-info">{{ $item->roleLabel() }}</span></td>
            <td>
                @if($item->is_active)
                    <span class="badge-status-yes">نشط</span>
                @else
                    <span class="badge-status-no">معطّل</span>
                @endif
            </td>
            <td>
                <div class="admin-actions">
                    <a href="{{ route('admin.admins.edit', $item->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="la la-edit"></i> تعديل
                    </a>
                    @if($item->id !== auth('admin')->id())
                        <form method="POST" action="{{ route('admin.admins.destroy', $item->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشرف؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="la la-trash"></i> حذف</button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@include('admin.includes.table-page-close')
@endsection
