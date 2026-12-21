<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminRoleController extends Controller
{
    private const PROTECTED_ROLES = ['super_admin', 'customer'];

    public function index(): View
    {
        Gate::authorize('admin.manageUsers');

        $roles = Role::query()
            ->with('permissions:id,name,label_ar')
            ->withCount('users')
            ->orderBy('label_ar')
            ->paginate(15);

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        Gate::authorize('admin.manageUsers');
        $permissions = Permission::query()->orderBy('label_ar')->get(['id', 'name', 'label_ar']);

        return view('admin.roles.create', compact('permissions'));
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        Gate::authorize('admin.manageUsers');
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $role = Role::query()->create([
                'name' => $data['name'],
                'label_ar' => $data['label_ar'],
                'description' => $data['description'] ?? null,
            ]);
            $role->permissions()->sync($data['permission_ids']);
        });

        return redirect()->route('admin.roles.index')->with('success', 'تم إنشاء الدور وربط صلاحياته.');
    }

    public function edit(Role $role): View
    {
        Gate::authorize('admin.manageUsers');
        $role->load('permissions:id,name,label_ar');
        $permissions = Permission::query()->orderBy('label_ar')->get(['id', 'name', 'label_ar']);
        $protected = in_array($role->name, self::PROTECTED_ROLES, true);

        return view('admin.roles.edit', compact('role', 'permissions', 'protected'));
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        Gate::authorize('admin.manageUsers');
        abort_if(in_array($role->name, self::PROTECTED_ROLES, true), 403, 'هذا دور أساسي محمي.');
        $data = $request->validated();

        DB::transaction(function () use ($role, $data): void {
            $role->update([
                'label_ar' => $data['label_ar'],
                'description' => $data['description'] ?? null,
            ]);
            $role->permissions()->sync($data['permission_ids']);
        });

        return redirect()->route('admin.roles.index')->with('success', 'تم تحديث الدور وصلاحياته.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('admin.manageUsers');
        abort_if(in_array($role->name, self::PROTECTED_ROLES, true), 403, 'لا يمكن حذف دور أساسي.');

        $deleted = DB::transaction(function () use ($role): bool {
            $lockedRole = Role::query()->lockForUpdate()->findOrFail($role->id);
            if ($lockedRole->users()->exists()) {
                return false;
            }

            $lockedRole->permissions()->detach();
            $lockedRole->delete();

            return true;
        });

        if (! $deleted) {
            return back()->withErrors(['role' => 'لا يمكن حذف دور مرتبط بمستخدمين. أزل التعيينات أولاً.']);
        }

        return redirect()->route('admin.roles.index')->with('success', 'تم حذف الدور.');
    }
}
