<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\PackageCategory;
use App\Models\TourPackage;
use App\Models\TripType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourPackageController extends Controller
{
    public function index()
    {
        $packages = TourPackage::with(['category', 'tripType'])
            ->orderBy('sort_order')
            ->get();

        return view('admin.pages.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.pages.packages.create', [
            'categories' => PackageCategory::orderBy('sort_order')->get(),
            'tripTypes' => TripType::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title_ar']);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'));
        }

        TourPackage::create($data);

        return redirect()->route('admin.packages.index')->with('success', 'تم إضافة الباقة بنجاح');
    }

    public function edit(TourPackage $package)
    {
        return view('admin.pages.packages.edit', [
            'package' => $package,
            'categories' => PackageCategory::orderBy('sort_order')->get(),
            'tripTypes' => TripType::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, TourPackage $package)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeImage($request->file('image_file'));
        }

        $package->update($data);

        return redirect()->route('admin.packages.index')->with('success', 'تم تحديث الباقة بنجاح');
    }

    public function destroy(TourPackage $package)
    {
        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'تم حذف الباقة بنجاح');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'category_id' => 'nullable|exists:package_categories,id',
            'trip_type_id' => 'nullable|exists:trip_types,id',
            'image' => 'nullable|string|max:500',
            'country' => 'nullable|string|max:100',
            'duration_days' => 'nullable|integer|min:1',
            'price_from' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'sort_order' => 'nullable|integer',
        ], [
            'title_ar.required' => 'اسم الباقة مطلوب',
        ]);

        $data['includes_flight'] = $request->boolean('includes_flight');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->input('sort_order', 0);
        $data['currency'] = $request->input('currency', 'SAR');

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        $slug = Str::slug($title, '-');
        $original = $slug;
        $count = 1;

        while (TourPackage::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug ?: Str::random(8);
    }

    private function storeImage($file): string
    {
        $path = $file->store('packages', 'public');

        return '/storage/' . $path;
    }
}
