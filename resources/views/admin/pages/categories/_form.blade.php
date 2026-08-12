@php $category = $category ?? null; @endphp

<div class="form-group">
    <label>اسم الفئة (عربي) *</label>
    <input type="text" name="name_ar" class="form-control" value="{{ old('name_ar', optional($category)->name_ar) }}" required>
</div>
<div class="form-group">
    <label>اسم الفئة (English)</label>
    <input type="text" name="name_en" class="form-control" value="{{ old('name_en', optional($category)->name_en) }}">
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>عدد الرحلات المعروض</label>
            <input type="number" name="trip_count" class="form-control" value="{{ old('trip_count', optional($category)->trip_count ?? 0) }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>ترتيب العرض</label>
            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', optional($category)->sort_order ?? 0) }}">
        </div>
    </div>
</div>
<div class="form-group">
    <label>رابط الصورة</label>
    <input type="text" name="image" class="form-control" value="{{ old('image', optional($category)->image) }}">
</div>
<div class="form-group">
    <label>أو رفع صورة</label>
    <input type="file" name="image_file" class="form-control" accept="image/*">
    @if(optional($category)->image)
        <img src="{{ $category->image }}" style="max-width:200px;margin-top:10px;">
    @endif
</div>
