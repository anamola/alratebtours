<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisaCountry;
use Illuminate\Http\Request;

class VisaCountryController extends Controller
{
    public function index()
    {
        $countries = VisaCountry::orderBy('sort_order')->get();

        return view('admin.pages.visas.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.pages.visas.create');
    }

    public function store(Request $request)
    {
        VisaCountry::create($this->validated($request));

        return redirect()->route('admin.visas.index')->with('success', 'تم إضافة الدولة بنجاح');
    }

    public function edit(VisaCountry $visa)
    {
        return view('admin.pages.visas.edit', compact('visa'));
    }

    public function update(Request $request, VisaCountry $visa)
    {
        $visa->update($this->validated($request));

        return redirect()->route('admin.visas.index')->with('success', 'تم تحديث الدولة بنجاح');
    }

    public function destroy(VisaCountry $visa)
    {
        $visa->delete();

        return redirect()->route('admin.visas.index')->with('success', 'تم حذف الدولة بنجاح');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'days' => 'nullable|string|max:100',
            'flag' => 'nullable|string|max:10',
            'sort_order' => 'nullable|integer',
        ], [
            'name.required' => 'اسم الدولة مطلوب',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->input('sort_order', 0);

        return $data;
    }
}
