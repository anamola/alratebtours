@php $visa = $visa ?? null; @endphp
<div class="form-group"><label>اسم الدولة *</label><input type="text" name="name" class="form-control" value="{{ old('name', optional($visa)->name) }}" required></div>
<div class="form-group"><label>نوع التأشيرة</label><input type="text" name="type" class="form-control" value="{{ old('type', optional($visa)->type) }}"></div>
<div class="form-group"><label>مدة الإنجاز</label><input type="text" name="days" class="form-control" value="{{ old('days', optional($visa)->days) }}"></div>
<div class="form-group"><label>علم (emoji)</label><input type="text" name="flag" class="form-control" value="{{ old('flag', optional($visa)->flag) }}"></div>
<div class="row"><div class="col-md-6"><div class="form-group"><label>الترتيب</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', optional($visa)->sort_order ?? 0) }}"></div></div>
<div class="col-md-6"><div class="form-group" style="margin-top:30px;"><label><input type="checkbox" name="is_active" value="1" {{ old('is_active', optional($visa)->is_active ?? true) ? 'checked' : '' }}> نشط</label></div></div></div>
