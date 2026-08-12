@php $tripType = $tripType ?? null; @endphp
<div class="form-group"><label>الاسم (عربي) *</label><input type="text" name="name_ar" class="form-control" value="{{ old('name_ar', optional($tripType)->name_ar) }}" required></div>
<div class="form-group"><label>الاسم (English)</label><input type="text" name="name_en" class="form-control" value="{{ old('name_en', optional($tripType)->name_en) }}"></div>
<div class="form-group"><label>أيقونة (FontAwesome)</label><input type="text" name="icon" class="form-control" value="{{ old('icon', optional($tripType)->icon) }}" placeholder="fas fa-plane"></div>
<div class="form-group"><label>الوصف</label><textarea name="description_ar" class="form-control" rows="3">{{ old('description_ar', optional($tripType)->description_ar) }}</textarea></div>
<div class="form-group"><label>ترتيب العرض</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', optional($tripType)->sort_order ?? 0) }}"></div>
<div class="form-group"><label>رابط الصورة</label><input type="text" name="image" class="form-control" value="{{ old('image', optional($tripType)->image) }}"></div>
<div class="form-group"><label>رفع صورة</label><input type="file" name="image_file" class="form-control" accept="image/*"></div>
