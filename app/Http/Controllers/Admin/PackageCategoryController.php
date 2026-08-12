<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageCategoryController extends Controller
{
    public function index()
    {
        $categories = PackageCategory::orderBy('sort_order')->get();

        return view('admin.pages.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.pages.categories.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name_ar']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'));
        }

        PackageCategory::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'تم إضافة الفئة بنجاح');
    }

    public function edit(PackageCategory $category)
    {
        return view('admin.pages.categories.edit', compact('category'));
    }

    public function update(Request $request, PackageCategory $category)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'));
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'تم تحديث الفئة بنجاح');
    }

    public function destroy(PackageCategory $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'تم حذف الفئة بنجاح');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:500',
            'trip_count' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer',
        ], [
            'name_ar.required' => 'اسم الفئة مطلوب',
        ]) + [
            'trip_count' => $request->input('trip_count', 0),
            'sort_order' => $request->input('sort_order', 0),
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name, '-');
        $original = $slug;
        $count = 1;

        while (PackageCategory::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug ?: Str::random(8);
    }

    private function storeImage($file): string
    {
        $path = $file->store('categories', 'public');

        return '/storage/' . $path;
    }
}
