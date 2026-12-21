<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreManagedUserRequest;
use App\Http\Requests\UpdateManagedUserRequest;
use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function create(): View
    {
        Gate::authorize('admin.manageUsers');
        $roles = Role::query()->where('name', '!=', 'customer')->orderBy('label_ar')->get(['id', 'name', 'label_ar']);
        $branches = Branch::query()->where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar', 'code']);

        return view('admin.users.create', compact('roles', 'branches'));
    }

    public function store(StoreManagedUserRequest $request): RedirectResponse
    {
        Gate::authorize('admin.manageUsers');
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'],
                'is_active' => (bool) $data['is_active'],
                'account_type' => 'employee',
            ]);
            $user->roles()->sync($data['role_ids'] ?? []);
            $user->branches()->sync($data['branch_ids'] ?? []);
        });

        return redirect()->route('admin.users.index')->with('success', 'تم إنشاء حساب الموظف وتعيين صلاحياته.');
    }

    public function index(Request $request): View
    {
        Gate::authorize('admin.manageUsers');

        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $role = $request->string('role')->toString();
        $employees = User::query()
            ->where('account_type', 'employee')
            ->with('roles:id,name,label_ar')
            ->withCount('branches')
            ->when($search !== '', fn ($query) => $query->where(function ($searchQuery) use ($search): void {
                $searchQuery->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            }))
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('is_active', $status === 'active'))
            ->when($role !== '', fn ($query) => $query->whereHas('roles', fn ($roleQuery) => $roleQuery->where('name', $role)))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();
        $roles = Role::query()->where('name', '!=', 'customer')->orderBy('label_ar')->get(['id', 'name', 'label_ar']);

        return view('admin.users.index', compact('employees', 'roles', 'search', 'status', 'role'));
    }

    public function update(
        UpdateManagedUserRequest $request,
        User $user,
    ): RedirectResponse {
        Gate::authorize('admin.manageUsers');
        abort_unless($user->account_type === 'employee', 404);

        $isActive = $request->boolean('is_active');
        $roleIds = $request->validated('role_ids', []);
        if ($request->user()->is($user) && (! $isActive || ! in_array((int) Role::where('name', 'super_admin')->value('id'), array_map('intval', $roleIds), true))) {
            return back()->withErrors(['user' => 'لا يمكن تعطيل حسابك أو إزالة دور المدير العام من حسابك.']);
        }

        DB::transaction(function () use ($user, $isActive, $roleIds): void {
            $user->update(['is_active' => $isActive]);
            $user->roles()->sync($roleIds);
        });

        return back()->with('success', 'تم تحديث حساب الموظف وأدواره.');
    }
}
