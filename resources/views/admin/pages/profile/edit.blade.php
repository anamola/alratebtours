@extends('layouts.admin')
@section('title', 'إعدادات الحساب')

@section('content')
@include('admin.includes.form-page-open', [
    'pageTitle' => 'إعدادات حسابي',
    'breadcrumb' => 'الحساب',
    'backUrl' => route('admin.dashboard'),
    'backLabel' => 'رجوع للوحة التحكم',
])

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('admin.profile.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>الاسم الكامل <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $adminUser->name) }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>اسم المستخدم <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $adminUser->username) }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>البريد الإلكتروني <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $adminUser->email) }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>الدور</label>
                <input type="text" class="form-control" value="{{ $adminUser->roleLabel() }}" disabled>
                <small class="text-muted">لا يمكن تغيير الدور من هنا — تواصل مع المدير العام.</small>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>كلمة مرور جديدة <small>(اتركها فارغة للإبقاء على الحالية)</small></label>
                <div class="admin-login-input-wrap position-relative">
                    <input type="password" name="password" id="profilePassword" class="form-control" autocomplete="new-password">
                    <button type="button" class="btn btn-sm btn-light admin-profile-toggle-pass" data-target="#profilePassword" aria-label="إظهار كلمة المرور">
                        <i class="la la-eye"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>تأكيد كلمة المرور</label>
                <div class="admin-login-input-wrap position-relative">
                    <input type="password" name="password_confirmation" id="profilePasswordConfirm" class="form-control" autocomplete="new-password">
                    <button type="button" class="btn btn-sm btn-light admin-profile-toggle-pass" data-target="#profilePasswordConfirm" aria-label="إظهار كلمة المرور">
                        <i class="la la-eye"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions mt-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary"><i class="la la-arrow-right"></i> رجوع</a>
        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
    </div>
</form>

@include('admin.includes.form-page-close')
@endsection

@section('script')
<script>
document.querySelectorAll('.admin-profile-toggle-pass').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var input = document.querySelector(btn.getAttribute('data-target'));
        if (!input) return;
        var isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.querySelector('i').classList.toggle('la-eye', !isHidden);
        btn.querySelector('i').classList.toggle('la-eye-slash', isHidden);
    });
});
</script>
@endsection
