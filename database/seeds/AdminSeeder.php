<?php

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $admin = Admin::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('admin'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        // تأكيد دور المدير العام للحساب الافتراضي إن وُجد مسبقاً
        if ($admin->role !== 'super_admin' || !$admin->is_active) {
            $admin->update([
                'role' => 'super_admin',
                'is_active' => true,
            ]);
        }
    }
}
