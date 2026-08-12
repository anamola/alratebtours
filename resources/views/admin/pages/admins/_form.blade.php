@php $adminUser = $adminUser ?? null; @endphp

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>الاسم الكامل <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', optional($adminUser)->name) }}" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>اسم المستخدم <span class="text-danger">*</span></label>
            <input type="text" name="username" class="form-control" value="{{ old('username', optional($adminUser)->username) }}" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>البريد الإلكتروني <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" value="{{ old('email', optional($adminUser)->email) }}" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>الدور / الصلاحية <span class="text-danger">*</span></label>
            <select name="role" class="form-control" required>
                @foreach($roles as $key => $label)
                    <option value="{{ $key }}" @if(old('role', optional($adminUser)->role ?? 'editor') === $key) selected @endif>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted d-block mt-1">
                @foreach(config('admin_permissions.roles') as $key => $meta)
                    <span class="d-block"><strong>{{ $meta['label'] }}:</strong> {{ $meta['description'] ?? '' }}</span>
                @endforeach
            </small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>كلمة المرور @if(!$adminUser)<span class="text-danger">*</span>@else<small>(اتركها فارغة للإبقاء على الحالية)</small>@endif</label>
            <input type="password" name="password" class="form-control" @if(!$adminUser) required @endif autocomplete="new-password">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <div class="custom-control custom-checkbox mt-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                    @if(old('is_active', optional($adminUser)->is_active ?? true)) checked @endif>
                <label class="custom-control-label" for="is_active">الحساب نشط</label>
            </div>
        </div>
    </div>
</div>
