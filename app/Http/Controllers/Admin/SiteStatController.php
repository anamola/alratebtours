<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteStat;
use Illuminate\Http\Request;

class SiteStatController extends Controller
{
    public function index(Request $request)
    {
        $section = $request->get('section', 'home');
        $stats = SiteStat::where('section', $section)->orderBy('sort_order')->get();

        return view('admin.pages.stats.index', compact('stats', 'section'));
    }

    public function create(Request $request)
    {
        $section = $request->get('section', 'home');

        return view('admin.pages.stats.create', compact('section'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        SiteStat::create($data);

        return redirect()->route('admin.stats.index', ['section' => $data['section']])
            ->with('success', 'تم إضافة الإحصائية بنجاح');
    }

    public function edit(SiteStat $stat)
    {
        return view('admin.pages.stats.edit', compact('stat'));
    }

    public function update(Request $request, SiteStat $stat)
    {
        $stat->update($this->validated($request));

        return redirect()->route('admin.stats.index', ['section' => $stat->section])
            ->with('success', 'تم تحديث الإحصائية بنجاح');
    }

    public function destroy(SiteStat $stat)
    {
        $section = $stat->section;
        $stat->delete();

        return redirect()->route('admin.stats.index', ['section' => $section])
            ->with('success', 'تم حذف الإحصائية بنجاح');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'section' => 'required|in:home,about,corporate',
            'number' => 'required|string|max:50',
            'label' => 'required|string|max:255',
            'sublabel' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ], [
            'number.required' => 'الرقم مطلوب',
            'label.required' => 'العنوان مطلوب',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->input('sort_order', 0);

        return $data;
    }
}
