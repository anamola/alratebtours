@extends('layouts.admin')
@section('title', 'آراء العملاء')

@section('content')
@include('admin.includes.table-page-open', [
    'pageTitle' => 'آراء العملاء',
    'breadcrumb' => 'آراء العملاء',
    'createUrl' => auth('admin')->user()->canManage('testimonials') ? route('admin.testimonials.create') : null,
    'createLabel' => 'إضافة رأي',
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="4" data-order-dir="asc" data-no-sort="5">
    <thead>
    <tr>
        <th>الاسم</th>
        <th>الدور</th>
        <th>النص</th>
        <th>التقييم</th>
        <th>الترتيب</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($testimonials as $item)
        <tr>
            <td><strong>{{ $item->name }}</strong></td>
            <td>{{ $item->role ?? '—' }}</td>
            <td>{{ \Illuminate\Support\Str::limit($item->content, 80) }}</td>
            <td>{{ str_repeat('★', $item->rating ?? 5) }}</td>
            <td>{{ $item->sort_order }}</td>
            <td>
                @if(auth('admin')->user()->canManage('testimonials'))
                <div class="admin-actions">
                    <a href="{{ route('admin.testimonials.edit', $item) }}" class="btn btn-outline-primary btn-sm"><i class="la la-edit"></i> تعديل</a>
                    <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" onsubmit="return confirm('حذف الرأي؟')">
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
