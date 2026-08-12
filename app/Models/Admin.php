<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class Admin extends Authenticatable
{
    protected $table = 'admins';

    protected $fillable = [
        'name',
        'username',
        'email',
        'photo',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function roleLabel(): string
    {
        return (string) config('admin_permissions.roles.' . $this->role . '.label', $this->role);
    }

    /**
     * @return array<int, string>
     */
    public function permissions(): array
    {
        return (array) config('admin_permissions.roles.' . $this->role . '.permissions', []);
    }

    public function hasPermission(string $permission): bool
    {
        $perms = $this->permissions();

        if (in_array('*', $perms, true)) {
            return true;
        }

        if (in_array($permission, $perms, true)) {
            return true;
        }

        // طلب عرض: يكفي امتلاك صلاحية الإدارة الكاملة للقسم
        if (Str::endsWith($permission, '.view')) {
            $module = Str::replaceLast('.view', '', $permission);

            return in_array($module, $perms, true);
        }

        return false;
    }

    /** عرض القسم (إدارة أو مشاهدة) */
    public function canView(string $module): bool
    {
        return $this->hasPermission($module) || $this->hasPermission($module . '.view');
    }

    /** إضافة / تعديل / حذف */
    public function canManage(string $module): bool
    {
        return $this->hasPermission($module);
    }

    public static function roleOptions(): array
    {
        $roles = config('admin_permissions.roles', []);
        $options = [];

        foreach ($roles as $key => $meta) {
            $options[$key] = $meta['label'] ?? $key;
        }

        return $options;
    }
}
