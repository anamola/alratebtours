<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresUploadedImages;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServicePageController extends Controller
{
    use StoresUploadedImages;

    public function index()
    {
        $services = Service::orderBy('sort_order')->get();

        return view('admin.pages.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.pages.services.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'), 'services');
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'تم إضافة الخدمة بنجاح');
    }

    public function edit(Service $service)
    {
        return view('admin.pages.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'), 'services');
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'تم تحديث الخدمة بنجاح');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'تم حذف الخدمة بنجاح');
    }

    public function toggle(Request $request, Service $service)
    {
        $request->validate([
            'field' => 'required|in:is_active,show_on_home',
        ]);

        $field = $request->input('field');
        $service->update([$field => !$service->{$field}]);

        return response()->json([
            'success' => true,
            'value' => (bool) $service->{$field},
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'nav_group' => 'nullable|string|max:50',
            'short' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:500',
            'badge' => 'nullable|string|max:255',
            'hero' => 'nullable|string|max:255',
            'intro' => 'nullable|string',
            'cta' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:500',
            'packages_category' => 'nullable|string|max:100',
            'packages_trip_type' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ], [
            'title.required' => 'اسم الخدمة مطلوب',
        ]);

        $data['features'] = $this->linesToArray($request->input('features_text'));
        $data['steps'] = $this->parseSteps($request);
        $data['faqs'] = $this->parseFaqs($request);
        $data['link_packages'] = $request->boolean('link_packages');
        $data['show_on_home'] = $request->boolean('show_on_home');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->input('sort_order', 0);
        $data['nav_group'] = $request->input('nav_group', 'other');

        return $data;
    }

    private function linesToArray(?string $text): array
    {
        if (!$text) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }

    private function parseSteps(Request $request): array
    {
        $steps = [];
        $titles = $request->input('step_titles', []);
        $descs = $request->input('step_descs', []);

        foreach ($titles as $i => $title) {
            $title = trim($title ?? '');
            $desc = trim($descs[$i] ?? '');
            if ($title || $desc) {
                $steps[] = ['title' => $title, 'desc' => $desc];
            }
        }

        return $steps;
    }

    private function parseFaqs(Request $request): array
    {
        $faqs = [];
        $questions = $request->input('faq_questions', []);
        $answers = $request->input('faq_answers', []);

        foreach ($questions as $i => $q) {
            $q = trim($q ?? '');
            $a = trim($answers[$i] ?? '');
            if ($q || $a) {
                $faqs[] = ['q' => $q, 'a' => $a];
            }
        }

        return $faqs;
    }

    private function uniqueSlug(string $title): string
    {
        $slug = Str::slug($title, '-');
        $original = $slug;
        $count = 1;

        while (Service::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug ?: Str::random(8);
    }
}
