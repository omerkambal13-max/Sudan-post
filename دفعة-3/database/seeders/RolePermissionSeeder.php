<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissionDefinitions = [
            ['name' => 'dashboard.view', 'label_ar' => 'عرض لوحة التحكم'],
            ['name' => 'users.manage', 'label_ar' => 'إدارة المستخدمين'],
            ['name' => 'shipments.create', 'label_ar' => 'إنشاء الشحنات'],
            ['name' => 'shipments.review', 'label_ar' => 'مراجعة طلبات الشحن'],
            ['name' => 'shipments.operations', 'label_ar' => 'تشغيل الشحنات وبيانات النقل'],
            ['name' => 'branches.manage', 'label_ar' => 'إدارة الفروع وتعيينها'],
            ['name' => 'pricing.manage', 'label_ar' => 'إدارة قواعد التسعير'],
            ['name' => 'services.manage', 'label_ar' => 'إدارة أنواع الخدمات'],
            ['name' => 'support.manage', 'label_ar' => 'إدارة تذاكر الدعم'],
            ['name' => 'audit.view', 'label_ar' => 'عرض سجل التدقيق'],
        ];

        $permissions = collect($permissionDefinitions)->mapWithKeys(fn (array $permission): array => [
            $permission['name'] => Permission::query()->updateOrCreate(
                ['name' => $permission['name']],
                ['label_ar' => $permission['label_ar']],
            ),
        ]);
        $allPermissionNames = $permissions->keys()->all();

        $roles = [
            'super_admin' => [
                'label_ar' => 'مدير النظام العام',
                'description' => 'إدارة النظام بالكامل وجميع الفروع والصلاحيات.',
                'permissions' => $allPermissionNames,
            ],
            'branch_manager' => [
                'label_ar' => 'مدير فرع',
                'description' => 'مراجعة الطلبات وتشغيل الشحنات ضمن الفروع المعيّنة.',
                'permissions' => ['dashboard.view', 'shipments.review', 'shipments.operations'],
            ],
            'shipment_reviewer' => [
                'label_ar' => 'مراجع طلبات الشحن',
                'description' => 'مراجعة طلبات الشحن وإدارة الشحنات ضمن نطاق الفروع.',
                'permissions' => ['dashboard.view', 'shipments.review'],
            ],
            'operations_staff' => [
                'label_ar' => 'موظف تشغيل',
                'description' => 'تنفيذ عمليات الشحن والنقل والتوصيل والتحصيل ضمن الفروع المعيّنة.',
                'permissions' => ['dashboard.view', 'shipments.operations', 'support.manage'],
            ],
            'customer' => [
                'label_ar' => 'عميل',
                'description' => 'إنشاء طلبات الشحن وإدارة الطلبات الخاصة به.',
                'permissions' => ['shipments.create'],
            ],
        ];

        foreach ($roles as $name => $definition) {
            $role = Role::query()->updateOrCreate(
                ['name' => $name],
                [
                    'label_ar' => $definition['label_ar'],
                    'description' => $definition['description'],
                ],
            );
            $role->permissions()->sync($permissions->only($definition['permissions'])->pluck('id'));
        }
    }
}
