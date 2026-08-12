<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = Admin::orderByRaw("FIELD(role, 'super_admin', 'manager', 'editor', 'support', 'viewer')")
            ->orderBy('name')
            ->get();

        return view('admin.pages.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.pages.admins.create', [
            'roles' => Admin::roleOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');

        Admin::create($data);

        return redirect()
            ->route('admin.admins.index')
            ->with(['success' => 'تم إنشاء حساب المشرف بنجاح']);
    }

    public function edit(Admin $admin)
    {
        return view('admin.pages.admins.edit', [
            'adminUser' => $admin,
            'roles' => Admin::roleOptions(),
        ]);
    }

    public function update(Request $request, Admin $admin)
    {
        $data = $this->validated($request, $admin->id);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');

        // منع تعطيل أو تخفيض آخر مدير عام
        if ($admin->isSuperAdmin() && ($data['role'] !== 'super_admin' || !$data['is_active'])) {
            $otherSuper = Admin::where('role', 'super_admin')
                ->where('id', '!=', $admin->id)
                ->where('is_active', true)
                ->exists();

            if (!$otherSuper) {
                return back()
                    ->withInput()
                    ->withErrors(['role' => 'يجب الإبقاء على مدير عام واحد نشط على الأقل.']);
            }
        }

        $admin->update($data);

        return redirect()
            ->route('admin.admins.index')
            ->with(['success' => 'تم تحديث حساب المشرف بنجاح']);
    }

    public function destroy(Admin $admin)
    {
        if ($admin->id === auth('admin')->id()) {
            return back()->withErrors(['error' => 'لا يمكنك حذف حسابك الحالي.']);
        }

        if ($admin->isSuperAdmin()) {
            $otherSuper = Admin::where('role', 'super_admin')
                ->where('id', '!=', $admin->id)
                ->where('is_active', true)
                ->exists();

            if (!$otherSuper) {
                return back()->withErrors(['error' => 'لا يمكن حذف آخر مدير عام.']);
            }
        }

        $admin->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with(['success' => 'تم حذف حساب المشرف']);
    }

    private function validated(Request $request, $adminId = null): array
    {
        $roles = array_keys(Admin::roleOptions());

        return $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('admins', 'username')->ignore($adminId),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($adminId),
            ],
            'role' => ['required', Rule::in($roles)],
            'password' => ($adminId ? 'nullable' : 'required') . '|string|min:6|confirmed',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'الاسم مطلوب',
            'username.required' => 'اسم المستخدم مطلوب',
            'username.unique' => 'اسم المستخدم مستخدم مسبقاً',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.unique' => 'البريد الإلكتروني مستخدم مسبقاً',
            'role.required' => 'الدور مطلوب',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب ألا تقل عن 6 أحرف',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
        ]);
    }
}
