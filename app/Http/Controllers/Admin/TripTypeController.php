<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresUploadedImages;
use App\Http\Controllers\Controller;
use App\Models\TripType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TripTypeController extends Controller
{
    use StoresUploadedImages;

    public function index()
    {
        $tripTypes = TripType::orderBy('sort_order')->get();

        return view('admin.pages.trip-types.index', compact('tripTypes'));
    }

    public function create()
    {
        return view('admin.pages.trip-types.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name_ar']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'), 'trip-types');
        }

        TripType::create($data);

        return redirect()->route('admin.trip-types.index')->with('success', 'تم إضافة نوع الرحلة بنجاح');
    }

    public function edit(TripType $tripType)
    {
        return view('admin.pages.trip-types.edit', compact('tripType'));
    }

    public function update(Request $request, TripType $tripType)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'), 'trip-types');
        }

        $tripType->update($data);

        return redirect()->route('admin.trip-types.index')->with('success', 'تم تحديث نوع الرحلة بنجاح');
    }

    public function destroy(TripType $tripType)
    {
        $tripType->delete();

        return redirect()->route('admin.trip-types.index')->with('success', 'تم حذف نوع الرحلة بنجاح');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|string|max:500',
            'description_ar' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ], [
            'name_ar.required' => 'اسم نوع الرحلة مطلوب',
        ]) + [
            'sort_order' => $request->input('sort_order', 0),
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name, '-');
        $original = $slug;
        $count = 1;

        while (TripType::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug ?: Str::random(8);
    }
}
