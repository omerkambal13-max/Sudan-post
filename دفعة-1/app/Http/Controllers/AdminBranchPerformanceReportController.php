<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\DeliveryAttempt;
use App\Models\DeliveryTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminBranchPerformanceReportController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewDeliveryTasks');

        $validated = $request->validate([
            'period' => ['nullable', 'in:7,30,90,all'],
            'branch_id' => ['nullable', 'integer', 'min:1'],
        ]);
        $period = $validated['period'] ?? '30';
        $selectedBranchId = (int) ($validated['branch_id'] ?? 0);
        $user = $request->user();
        $branchQuery = Branch::query()->where('is_active', true);

        if (! $user->hasRole('super_admin')) {
            $branchQuery->whereIn('id', $user->branches()->select('branches.id'));
        }

        if ($selectedBranchId > 0) {
            abort_unless((clone $branchQuery)->whereKey($selectedBranchId)->exists(), 403);
            $branchQuery->whereKey($selectedBranchId);
        }

        $branches = $branchQuery->orderBy('name_ar')->get(['id', 'name_ar', 'code']);
        $branchIds = $branches->modelKeys();
        $since = $period === 'all' ? null : now()->subDays((int) $period);

        $tasksCreated = DeliveryTask::query()
            ->selectRaw('branch_id, COUNT(*) as aggregate')
            ->whereIn('branch_id', $branchIds)
            ->when($since, fn ($query) => $query->where('created_at', '>=', $since))
            ->groupBy('branch_id')
            ->pluck('aggregate', 'branch_id');

        $tasksCompleted = DeliveryTask::query()
            ->selectRaw('branch_id, COUNT(*) as aggregate')
            ->whereIn('branch_id', $branchIds)
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->when($since, fn ($query) => $query->where('completed_at', '>=', $since))
            ->groupBy('branch_id')
            ->pluck('aggregate', 'branch_id');

        $overdueTasks = DeliveryTask::query()
            ->selectRaw('branch_id, COUNT(*) as aggregate')
            ->whereIn('branch_id', $branchIds)
            ->whereIn('status', ['assigned', 'in_progress'])
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<', now())
            ->groupBy('branch_id')
            ->pluck('aggregate', 'branch_id');

        $failedAttempts = DeliveryAttempt::query()
            ->join('delivery_tasks', 'delivery_tasks.id', '=', 'delivery_attempts.delivery_task_id')
            ->selectRaw('delivery_tasks.branch_id, COUNT(*) as aggregate')
            ->whereIn('delivery_tasks.branch_id', $branchIds)
            ->where('delivery_attempts.outcome', 'failed')
            ->when($since, fn ($query) => $query->where('delivery_attempts.attempted_at', '>=', $since))
            ->groupBy('delivery_tasks.branch_id')
            ->pluck('aggregate', 'delivery_tasks.branch_id');

        $rows = $branches->map(fn (Branch $branch): array => [
            'branch' => $branch,
            'tasks_created' => (int) ($tasksCreated[$branch->id] ?? 0),
            'tasks_completed' => (int) ($tasksCompleted[$branch->id] ?? 0),
            'failed_attempts' => (int) ($failedAttempts[$branch->id] ?? 0),
            'overdue_tasks' => (int) ($overdueTasks[$branch->id] ?? 0),
        ]);

        $summary = [
            'tasks_created' => $rows->sum('tasks_created'),
            'tasks_completed' => $rows->sum('tasks_completed'),
            'failed_attempts' => $rows->sum('failed_attempts'),
            'overdue_tasks' => $rows->sum('overdue_tasks'),
        ];

        return view('admin.branch-performance-reports.index', compact(
            'rows',
            'summary',
            'branches',
            'period',
            'selectedBranchId',
        ));
    }
}
