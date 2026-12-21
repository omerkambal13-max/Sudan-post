<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminAuditController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewAudit');

        $search = trim($request->string('search')->toString());
        $action = trim($request->string('action')->toString());
        $records = ActivityLog::query()
            ->with('user:id,name,email')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('action', 'like', "%{$search}%")
                    ->orWhere('subject_type', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            }))
            ->when($action !== '', fn ($query) => $query->where('action', 'like', "%{$action}%"))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.audit.index', compact('records', 'search', 'action'));
    }
}
