@php $package = $package ?? null; @endphp

<div class="row">
    <div class="col-md-8">
        <div class="form-group">
            <label>اسم الباقة (عربي) *</label>
            <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', optional($package)->title_ar) }}" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>اسم الباقة (English)</label>
            <input type="text" name="title_en" class="form-control" value="{{ old('title_en', optional($package)->title_en) }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>الفئة</label>
            <select name="category_id" class="form-control">
                <option value="">— اختر الفئة —</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', optional($package)->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name_ar }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>نوع الرحلة</label>
            <select name="trip_type_id" class="form-control">
                <option value="">— اختر النوع —</option>
                @foreach($tripTypes as $type)
                    <option value="{{ $type->id }}" {{ old('trip_type_id', optional($package)->trip_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name_ar }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>الدولة</label>
            <input type="text" name="country" class="form-control" value="{{ old('country', optional($package)->country) }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>المدة (أيام)</label>
            <input type="number" name="duration_days" class="form-control" value="{{ old('duration_days', optional($package)->duration_days) }}" min="1">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>ترتيب العرض</label>
            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', optional($package)->sort_order ?? 0) }}">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>السعر من</label>
            <input type="number" step="0.01" name="price_from" class="form-control" value="{{ old('price_from', optional($package)->price_from) }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>العملة</label>
            <input type="text" name="currency" class="form-control" value="{{ old('currency', optional($package)->currency ?? 'SAR') }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group" style="margin-top:28px;">
            <label><input type="checkbox" name="includes_flight" value="1" {{ old('includes_flight', optional($package)->includes_flight) ? 'checked' : '' }}> يشمل الطيران</label><br>
            <label><input type="checkbox" name="is_featured" value="1" {{ old('is_featured', optional($package)->is_featured) ? 'checked' : '' }}> باقة مميزة</label><br>
            <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', optional($package)->is_active ?? true) ? 'checked' : '' }}> نشط</label>
        </div>
    </div>
</div>

<div class="form-group">
    <label>رابط الصورة</label>
    <input type="text" name="image" class="form-control" value="{{ old('image', optional($package)->image) }}" placeholder="https://...">
</div>

<div class="form-group">
    <label>أو رفع صورة</label>
    <input type="file" name="image_file" class="form-control" accept="image/*">
    @if(optional($package)->image)
        <img src="{{ $package->image }}" style="max-width:200px;margin-top:10px;border-radius:8px;">
    @endif
</div>

<div class="form-group">
    <label>الوصف (عربي)</label>
    <textarea name="description_ar" class="form-control" rows="5">{{ old('description_ar', optional($package)->description_ar) }}</textarea>
</div>

<div class="form-group">
    <label>الوصف (English)</label>
    <textarea name="description_en" class="form-control" rows="5">{{ old('description_en', optional($package)->description_en) }}</textarea>
</div>
