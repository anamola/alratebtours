@extends('layouts.admin')
@section('title', 'رسائل التواصل')

@section('content')
@include('admin.includes.table-page-open', [
    'pageTitle' => 'رسائل التواصل',
    'breadcrumb' => 'الرسائل',
    'createUrl' => null,
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="3" data-order-dir="desc" data-no-sort="5">
    <thead>
    <tr>
        <th>الاسم</th>
        <th>الهاتف</th>
        <th>الموضوع</th>
        <th>التاريخ</th>
        <th>الحالة</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($messages as $message)
        <tr>
            <td><strong>{{ $message->name }}</strong></td>
            <td>{{ $message->phone ?? '—' }}</td>
            <td>{{ $message->subject ?? '—' }}</td>
            <td data-order="{{ $message->created_at->timestamp }}">{{ $message->created_at->format('Y-m-d H:i') }}</td>
            <td>{!! $message->is_read ? '<span class="badge-status-info">مقروء</span>' : '<span class="badge-status-warn">جديد</span>' !!}</td>
            <td>
                <div class="admin-actions">
                    <a href="{{ route('admin.messages.show', $message->id) }}" class="btn btn-primary btn-sm"><i class="la la-eye"></i> عرض</a>
                    @if(auth('admin')->user()->canManage('messages'))
                    <form method="POST" action="{{ route('admin.messages.destroy', $message->id) }}" onsubmit="return confirm('حذف الرسالة؟')">
                        @csrf @method('DELETE')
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
