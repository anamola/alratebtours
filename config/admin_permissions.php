<?php

/**
 * أدوار وصلاحيات لوحة التحكم.
 *
 * الصلاحية بدون لاحقة = عرض + إدارة (إضافة/تعديل/حذف)
 * الصلاحية مع .view = عرض فقط
 */
return [

    'roles' => [

        'super_admin' => [
            'label' => 'مدير عام',
            'description' => 'صلاحيات كاملة بما فيها إدارة الحسابات',
            'permissions' => ['*', 'admins'],
        ],

        'manager' => [
            'label' => 'مدير محتوى',
            'description' => 'إدارة المحتوى والإعدادات دون حسابات المشرفين',
            'permissions' => [
                'dashboard',
                'settings',
                'packages',
                'categories',
                'trip_types',
                'slides',
                'visas',
                'services',
                'testimonials',
                'stats',
                'messages',
            ],
        ],

        'editor' => [
            'label' => 'محرر',
            'description' => 'إدارة الباقات والخدمات والمحتوى الظاهر',
            'permissions' => [
                'dashboard',
                'packages',
                'categories',
                'trip_types',
                'slides',
                'visas',
                'services',
                'testimonials',
                'stats',
            ],
        ],

        'support' => [
            'label' => 'دعم فني',
            'description' => 'متابعة رسائل التواصل والرد عليها',
            'permissions' => [
                'dashboard',
                'messages',
            ],
        ],

        'viewer' => [
            'label' => 'مشاهد',
            'description' => 'عرض المحتوى فقط دون تعديل',
            'permissions' => [
                'dashboard',
                'settings.view',
                'packages.view',
                'categories.view',
                'trip_types.view',
                'slides.view',
                'visas.view',
                'services.view',
                'testimonials.view',
                'stats.view',
                'messages.view',
            ],
        ],

    ],

];
