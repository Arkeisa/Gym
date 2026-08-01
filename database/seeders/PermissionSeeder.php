<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Categories
            ['name' => 'مشاهده دسته‌بندی‌ها', 'slug' => 'categories.view', 'group' => 'categories'],
            ['name' => 'ایجاد دسته‌بندی', 'slug' => 'categories.create', 'group' => 'categories'],
            ['name' => 'ویرایش دسته‌بندی', 'slug' => 'categories.update', 'group' => 'categories'],
            ['name' => 'حذف دسته‌بندی', 'slug' => 'categories.delete', 'group' => 'categories'],

            // Discounts
            ['name' => 'مشاهده کدهای تخفیف', 'slug' => 'discounts.view', 'group' => 'discounts'],
            ['name' => 'ایجاد کد تخفیف', 'slug' => 'discounts.create', 'group' => 'discounts'],
            ['name' => 'ویرایش کد تخفیف', 'slug' => 'discounts.update', 'group' => 'discounts'],
            ['name' => 'حذف کد تخفیف', 'slug' => 'discounts.delete', 'group' => 'discounts'],

            // Pages/Content
            ['name' => 'مشاهده صفحات', 'slug' => 'pages.view', 'group' => 'pages'],
            ['name' => 'ایجاد صفحه', 'slug' => 'pages.create', 'group' => 'pages'],
            ['name' => 'ویرایش صفحه', 'slug' => 'pages.update', 'group' => 'pages'],
            ['name' => 'حذف صفحه', 'slug' => 'pages.delete', 'group' => 'pages'],

            // Reports
            ['name' => 'مشاهده گزارش‌ها', 'slug' => 'reports.view', 'group' => 'reports'],
            ['name' => 'خروجی گزارش‌ها', 'slug' => 'reports.export', 'group' => 'reports'],

            // Packages
            ['name' => 'مشاهده پکیج‌ها', 'slug' => 'packages.view', 'group' => 'packages'],
            ['name' => 'ایجاد پکیج', 'slug' => 'packages.create', 'group' => 'packages'],
            ['name' => 'ویرایش پکیج', 'slug' => 'packages.update', 'group' => 'packages'],
            ['name' => 'حذف پکیج', 'slug' => 'packages.delete', 'group' => 'packages'],

            // Videos
            ['name' => 'مشاهده ویدیوها', 'slug' => 'videos.view', 'group' => 'videos'],
            ['name' => 'ایجاد ویدیو', 'slug' => 'videos.create', 'group' => 'videos'],
            ['name' => 'ویرایش ویدیو', 'slug' => 'videos.update', 'group' => 'videos'],
            ['name' => 'حذف ویدیو', 'slug' => 'videos.delete', 'group' => 'videos'],
            ['name' => 'انتشار ویدیو', 'slug' => 'videos.publish', 'group' => 'videos'],

            // Users
            ['name' => 'مشاهده کاربران', 'slug' => 'users.view', 'group' => 'users'],
            ['name' => 'ایجاد کاربر', 'slug' => 'users.create', 'group' => 'users'],
            ['name' => 'ویرایش کاربر', 'slug' => 'users.update', 'group' => 'users'],
            ['name' => 'حذف کاربر', 'slug' => 'users.delete', 'group' => 'users'],
            ['name' => 'مدیریت نقش‌ها', 'slug' => 'users.manage-roles', 'group' => 'users'],

            // Subscriptions
            ['name' => 'مشاهده اشتراک‌ها', 'slug' => 'subscriptions.view', 'group' => 'subscriptions'],
            ['name' => 'مدیریت اشتراک‌ها', 'slug' => 'subscriptions.manage', 'group' => 'subscriptions'],

            // Manual Access
            ['name' => 'مشاهده دسترسی دستی', 'slug' => 'manual-access.view', 'group' => 'manual-access'],
            ['name' => 'ایجاد دسترسی دستی', 'slug' => 'manual-access.create', 'group' => 'manual-access'],
            ['name' => 'حذف دسترسی دستی', 'slug' => 'manual-access.delete', 'group' => 'manual-access'],

            // Theme
            ['name' => 'مشاهده تنظیمات پوسته', 'slug' => 'theme.view', 'group' => 'theme'],
            ['name' => 'ویرایش تنظیمات پوسته', 'slug' => 'theme.update', 'group' => 'theme'],

            // Settings
            ['name' => 'مشاهده تنظیمات', 'slug' => 'settings.view', 'group' => 'settings'],
            ['name' => 'ویرایش تنظیمات', 'slug' => 'settings.update', 'group' => 'settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['slug' => $permission['slug']], $permission);
        }

        $superAdmin = Role::where('slug', 'super-admin')->first();
        $admin = Role::where('slug', 'admin')->first();
        $member = Role::where('slug', 'member')->first();

        if ($superAdmin) {
            $allPermissions = Permission::pluck('id');
            $superAdmin->permissions()->syncWithoutDetaching($allPermissions);
        }

        if ($admin) {
            $adminPermissions = [
                'subscriptions.view',
                'subscriptions.manage',
                'discounts.view',
                'discounts.create',
                'discounts.update',
                'discounts.delete',
                'pages.view',
                'pages.create',
                'pages.update',
                'pages.delete',
                'reports.view',
                'reports.export',
            ];
            $permissionIds = Permission::whereIn('slug', $adminPermissions)->pluck('id');
            $admin->permissions()->syncWithoutDetaching($permissionIds);
        }

        if ($member) {
            $member->permissions()->detach();
        }
    }
}
