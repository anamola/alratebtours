@php $testimonial = $testimonial ?? null; @endphp
<div class="form-group"><label>اسم العميل *</label><input type="text" name="name" class="form-control" value="{{ old('name', optional($testimonial)->name) }}" required></div>
<div class="form-group"><label>الدور / الوصف</label><input type="text" name="role" class="form-control" value="{{ old('role', optional($testimonial)->role) }}"></div>
<div class="form-group"><label>نص الرأي *</label><textarea name="content" class="form-control" rows="4" required>{{ old('content', optional($testimonial)->content) }}</textarea></div>
<div class="row">
<div class="col-md-4"><div class="form-group"><label>حرف الأفاتار</label><input type="text" name="avatar_letter" class="form-control" maxlength="2" value="{{ old('avatar_letter', optional($testimonial)->avatar_letter) }}"></div></div>
<div class="col-md-4"><div class="form-group"><label>التقييم</label><input type="number" name="rating" min="1" max="5" class="form-control" value="{{ old('rating', optional($testimonial)->rating ?? 5) }}"></div></div>
<div class="col-md-4"><div class="form-group"><label>الترتيب</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', optional($testimonial)->sort_order ?? 0) }}"></div></div>
</div>
<div class="form-group"><label><input type="checkbox" name="is_active" value="1" {{ old('is_active', optional($testimonial)->is_active ?? true) ? 'checked' : '' }}> نشط</label></div>
