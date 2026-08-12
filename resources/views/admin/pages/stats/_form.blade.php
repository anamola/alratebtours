@php $stat = $stat ?? null; $section = $section ?? optional($stat)->section ?? 'home'; @endphp
<input type="hidden" name="section" value="{{ old('section', $section) }}">
<div class="form-group"><label>الرقم *</label><input type="text" name="number" class="form-control" value="{{ old('number', optional($stat)->number) }}" required placeholder="15000 أو +100 أو 24/7"></div>
<div class="form-group"><label>العنوان *</label><input type="text" name="label" class="form-control" value="{{ old('label', optional($stat)->label) }}" required></div>
<div class="form-group"><label>وصف فرعي</label><input type="text" name="sublabel" class="form-control" value="{{ old('sublabel', optional($stat)->sublabel) }}"></div>
<div class="row"><div class="col-md-6"><div class="form-group"><label>الترتيب</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', optional($stat)->sort_order ?? 0) }}"></div></div>
<div class="col-md-6"><div class="form-group" style="margin-top:30px;"><label><input type="checkbox" name="is_active" value="1" {{ old('is_active', optional($stat)->is_active ?? true) ? 'checked' : '' }}> نشط</label></div></div></div>
