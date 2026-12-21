<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $configuration = config('admin.seed');
        $email = trim((string) ($configuration['email'] ?? ''));
        $password = (string) ($configuration['password'] ?? '');

        if ($email === '' || $password === '') {
            throw new RuntimeException(
                'ADMIN_EMAIL و ADMIN_PASSWORD مطلوبان لتشغيل AdminUserSeeder. أضفهما إلى .env ثم أعد المحاولة.',
            );
        }

        if (strlen($password) < 12) {
            throw new RuntimeException('يجب أن تكون ADMIN_PASSWORD بطول 12 محرفاً على الأقل.');
        }

        $this->call(RolePermissionSeeder::class);
        $role = Role::query()->where('name', 'super_admin')->firstOrFail();

        $admin = User::query()->firstOrNew(['email' => $email]);
        $admin->fill([
            'name' => (string) ($configuration['name'] ?? 'مدير النظام'),
            'phone' => trim((string) ($configuration['phone'] ?? '')) ?: null,
            'is_active' => true,
            'account_type' => 'employee',
        ]);

        if (! $admin->exists || ! Hash::check($password, (string) $admin->password)) {
            $admin->password = Hash::make($password);
        }

        $admin->save();
        $admin->roles()->syncWithoutDetaching([$role->id]);
    }
}
