<?php

namespace App\Http\Controllers;

use App\Http\Requests\SyncUserBranchesRequest;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminBranchAssignmentController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.manageBranches');

        $employees = User::query()
            ->where('account_type', 'employee')
            ->with(['branches:id,name_ar,code'])
            ->orderBy('name')
            ->paginate(12);
        $branches = Branch::query()
            ->where('is_active', true)
            ->orderBy('name_ar')
            ->get(['id', 'name_ar', 'code']);

        return view('admin.branch-assignments.index', compact('employees', 'branches'));
    }

    public function update(
        SyncUserBranchesRequest $request,
        User $user,
    ): RedirectResponse {
        Gate::authorize('admin.manageBranches');
        abort_unless($user->account_type === 'employee', 404);

        $user->branches()->sync($request->validated('branch_ids', []));

        return back()->with('success', 'تم تحديث فروع الموظف بنجاح.');
    }
}
