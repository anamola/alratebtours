@php $slide = $slide ?? null; @endphp
<div class="form-group"><label>العنوان *</label><input type="text" name="title" class="form-control" value="{{ old('title', optional($slide)->title) }}" required></div>
<div class="form-group"><label>العنوان الفرعي</label><input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', optional($slide)->subtitle) }}"></div>
<div class="form-group"><label>الوصف</label><textarea name="description" class="form-control" rows="3">{{ old('description', optional($slide)->description) }}</textarea></div>
<div class="form-group"><label>شارة الهيرو (اختياري)</label><input type="text" name="badge" class="form-control" value="{{ old('badge', optional($slide)->badge) }}"></div>
<div class="row">
    <div class="col-md-6"><div class="form-group"><label>ترتيب العرض</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', optional($slide)->sort_order ?? 0) }}"></div></div>
    <div class="col-md-6"><div class="form-group" style="margin-top:30px;"><label><input type="checkbox" name="is_active" value="1" {{ old('is_active', optional($slide)->is_active ?? true) ? 'checked' : '' }}> نشط</label></div></div>
</div>
<div class="form-group"><label>رابط الصورة</label><input type="text" name="image" class="form-control" value="{{ old('image', optional($slide)->image) }}"></div>
<div class="form-group"><label>أو رفع صورة</label><input type="file" name="image_file" class="form-control" accept="image/*">@if(optional($slide)->image)<img src="{{ $slide->image }}" style="max-width:200px;margin-top:10px;">@endif</div>
