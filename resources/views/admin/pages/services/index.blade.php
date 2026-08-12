@extends('layouts.admin')
@section('title', 'الخدمات')

@section('content')
@include('admin.includes.table-page-open', [
    'pageTitle' => 'الخدمات',
    'breadcrumb' => 'الخدمات',
    'createUrl' => auth('admin')->user()->canManage('services') ? route('admin.services.create') : null,
    'createLabel' => 'إضافة خدمة',
])

<table class="table table-striped table-bordered admin-datatable nowrap" data-order-col="4" data-order-dir="asc" data-no-sort="2,3,6">
    <thead>
    <tr>
        <th>الخدمة</th>
        <th>Slug</th>
        <th>الرئيسية</th>
        <th>نشط</th>
        <th>الترتيب</th>
        <th>المجموعة</th>
        <th>إجراءات</th>
    </tr>
    </thead>
    <tbody>
    @foreach($services as $service)
        <tr data-service-id="{{ $service->id }}">
            <td><strong>{{ $service->title }}</strong><br><small class="text-muted">{{ \Illuminate\Support\Str::limit($service->short, 50) }}</small></td>
            <td><code>{{ $service->slug }}</code></td>
            <td class="text-center">
                @if(auth('admin')->user()->canManage('services'))
                <label class="admin-switch" title="عرض في الصفحة الرئيسية">
                    <input type="checkbox" class="js-service-toggle"
                           data-url="{{ route('admin.services.toggle', $service) }}"
                           data-field="show_on_home"
                           {{ $service->show_on_home ? 'checked' : '' }}>
                    <span class="admin-switch-slider"></span>
                </label>
                @else
                    {!! $service->show_on_home ? '<span class="badge-status-yes">نعم</span>' : '<span class="badge-status-no">لا</span>' !!}
                @endif
            </td>
            <td class="text-center">
                @if(auth('admin')->user()->canManage('services'))
                <label class="admin-switch" title="تفعيل / إيقاف الخدمة">
                    <input type="checkbox" class="js-service-toggle"
                           data-url="{{ route('admin.services.toggle', $service) }}"
                           data-field="is_active"
                           {{ $service->is_active ? 'checked' : '' }}>
                    <span class="admin-switch-slider"></span>
                </label>
                @else
                    {!! $service->is_active ? '<span class="badge-status-yes">نعم</span>' : '<span class="badge-status-no">لا</span>' !!}
                @endif
            </td>
            <td>{{ $service->sort_order }}</td>
            <td>{{ $service->nav_group }}</td>
            <td>
                @if(auth('admin')->user()->canManage('services'))
                <div class="admin-actions">
                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-outline-primary btn-sm"><i class="la la-edit"></i> تعديل</a>
                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('حذف الخدمة؟')">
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

@section('script')
<script>
(function () {
    var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    document.addEventListener('change', function (e) {
        var input = e.target;
        if (!input.classList.contains('js-service-toggle')) return;

        var url = input.dataset.url;
        var field = input.dataset.field;
        var previous = !input.checked;

        input.disabled = true;

        fetch(url, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ field: field })
        })
        .then(function (res) {
            if (!res.ok) throw new Error('toggle failed');
            return res.json();
        })
        .then(function (data) {
            input.checked = !!data.value;
        })
        .catch(function () {
            input.checked = previous;
            alert('تعذر حفظ التغيير، حاول مرة أخرى');
        })
        .finally(function () {
            input.disabled = false;
        });
    });
})();
</script>
@endsection
