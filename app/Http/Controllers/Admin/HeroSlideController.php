<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresUploadedImages;
use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    use StoresUploadedImages;

    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->get();

        return view('admin.pages.slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.pages.slides.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'), 'slides');
        }

        HeroSlide::create($data);

        return redirect()->route('admin.slides.index')->with('success', 'تم إضافة الشريحة بنجاح');
    }

    public function edit(HeroSlide $slide)
    {
        return view('admin.pages.slides.edit', compact('slide'));
    }

    public function update(Request $request, HeroSlide $slide)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'), 'slides');
        }

        $slide->update($data);

        return redirect()->route('admin.slides.index')->with('success', 'تم تحديث الشريحة بنجاح');
    }

    public function destroy(HeroSlide $slide)
    {
        $slide->delete();

        return redirect()->route('admin.slides.index')->with('success', 'تم حذف الشريحة بنجاح');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'badge' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ], [
            'title.required' => 'عنوان الشريحة مطلوب',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->input('sort_order', 0);

        return $data;
    }
}
