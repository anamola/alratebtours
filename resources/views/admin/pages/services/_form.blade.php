@php
    $service = $service ?? null;
    $steps = old('step_titles') ? collect(old('step_titles'))->map(fn($t, $i) => ['title' => $t, 'desc' => old('step_descs')[$i] ?? '']) : collect(optional($service)->steps ?? []);
    while ($steps->count() < 3) { $steps->push(['title' => '', 'desc' => '']); }
    $faqs = old('faq_questions') ? collect(old('faq_questions'))->map(fn($q, $i) => ['q' => $q, 'a' => old('faq_answers')[$i] ?? '']) : collect(optional($service)->faqs ?? []);
    while ($faqs->count() < 2) { $faqs->push(['q' => '', 'a' => '']); }
@endphp
<div class="form-group"><label>اسم الخدمة *</label><input type="text" name="title" class="form-control" value="{{ old('title', optional($service)->title) }}" required></div>
<div class="row">
<div class="col-md-4"><div class="form-group"><label>مجموعة القائمة</label><select name="nav_group" class="form-control"><option value="main" {{ old('nav_group', optional($service)->nav_group) === 'main' ? 'selected' : '' }}>رئيسية</option><option value="other" {{ old('nav_group', optional($service)->nav_group ?? 'other') === 'other' ? 'selected' : '' }}>أخرى</option><option value="services" {{ old('nav_group', optional($service)->nav_group) === 'services' ? 'selected' : '' }}>خدمات</option></select></div></div>
<div class="col-md-4"><div class="form-group"><label>أيقونة</label><input type="text" name="icon" class="form-control" value="{{ old('icon', optional($service)->icon) }}"></div></div>
<div class="col-md-4"><div class="form-group"><label>الترتيب</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', optional($service)->sort_order ?? 0) }}"></div></div>
</div>
<div class="form-group"><label>وصف قصير</label><textarea name="short" class="form-control" rows="2">{{ old('short', optional($service)->short) }}</textarea></div>
<div class="form-group"><label>عنوان الهيرو</label><input type="text" name="hero" class="form-control" value="{{ old('hero', optional($service)->hero) }}"></div>
<div class="form-group"><label>مقدمة</label><textarea name="intro" class="form-control" rows="3">{{ old('intro', optional($service)->intro) }}</textarea></div>
<div class="form-group"><label>المميزات (سطر لكل ميزة)</label><textarea name="features_text" class="form-control" rows="5">{{ old('features_text', isset($service) ? implode("\n", $service->features ?? []) : '') }}</textarea></div>
<h5>خطوات الخدمة</h5>
@foreach($steps->take(3) as $i => $step)
<div class="row"><div class="col-md-5"><input type="text" name="step_titles[]" class="form-control mb-2" placeholder="عنوان الخطوة" value="{{ $step['title'] ?? '' }}"></div>
<div class="col-md-7"><input type="text" name="step_descs[]" class="form-control mb-2" placeholder="وصف الخطوة" value="{{ $step['desc'] ?? '' }}"></div></div>
@endforeach
<h5 class="mt-2">أسئلة شائعة</h5>
@foreach($faqs->take(2) as $faq)
<div class="form-group"><input type="text" name="faq_questions[]" class="form-control mb-1" placeholder="السؤال" value="{{ $faq['q'] ?? '' }}"><textarea name="faq_answers[]" class="form-control mb-2" rows="2" placeholder="الجواب">{{ $faq['a'] ?? '' }}</textarea></div>
@endforeach
<div class="row">
<div class="col-md-6"><div class="form-group"><label>نص زر CTA</label><input type="text" name="cta" class="form-control" value="{{ old('cta', optional($service)->cta) }}"></div></div>
<div class="col-md-6"><div class="form-group"><label>رسالة واتساب</label><input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', optional($service)->whatsapp) }}"></div></div>
</div>
<div class="row">
<div class="col-md-4"><div class="form-group"><label>فئة باقات مرتبطة (slug)</label><input type="text" name="packages_category" class="form-control" value="{{ old('packages_category', optional($service)->packages_category) }}"></div></div>
<div class="col-md-4"><div class="form-group"><label>نوع رحلة مرتبط (slug)</label><input type="text" name="packages_trip_type" class="form-control" value="{{ old('packages_trip_type', optional($service)->packages_trip_type) }}"></div></div>
<div class="col-md-4"><div class="form-group"><label>شارة</label><input type="text" name="badge" class="form-control" value="{{ old('badge', optional($service)->badge) }}"></div></div>
</div>
<div class="form-group"><label>رابط الصورة</label><input type="text" name="image" class="form-control" value="{{ old('image', optional($service)->image) }}"></div>
<div class="form-group"><label>رفع صورة</label><input type="file" name="image_file" class="form-control" accept="image/*"></div>
<div class="form-group">
<label><input type="checkbox" name="link_packages" value="1" {{ old('link_packages', optional($service)->link_packages) ? 'checked' : '' }}> ربط بباقات مميزة</label><br>
<label><input type="checkbox" name="show_on_home" value="1" {{ old('show_on_home', optional($service)->show_on_home) ? 'checked' : '' }}> عرض في الصفحة الرئيسية</label><br>
<label><input type="checkbox" name="is_active" value="1" {{ old('is_active', optional($service)->is_active ?? true) ? 'checked' : '' }}> نشط</label>
</div>
