<?php

namespace App\Http\Controllers;

use App\Models\DeliveryAttempt;
use App\Models\DeliveryTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminOperationsReportController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewDeliveryTasks');

        $branchIds = $request->user()->hasRole('super_admin')
            ? null
            : $request->user()->branches()->pluck('branches.id');
        $scope = fn ($query) => $query->when(
            $branchIds !== null,
            fn ($scopedQuery) => $scopedQuery->whereIn('branch_id', $branchIds),
        );

        $overdueTasks = $scope(DeliveryTask::query())
            ->with(['shipment:id,tracking_number,receiver_name,receiver_phone', 'branch:id,name_ar', 'assignedTo:id,name'])
            ->whereIn('status', ['assigned', 'in_progress'])
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<', now())
            ->latest('scheduled_at')
            ->paginate(12, ['*'], 'overdue_page')
            ->withQueryString();

        $failedAttempts = DeliveryAttempt::query()
            ->where('outcome', 'failed')
            ->whereHas('task', $scope)
            ->with(['task:id,shipment_id,branch_id,assigned_to,status', 'task.shipment:id,tracking_number,receiver_name,receiver_phone', 'task.branch:id,name_ar', 'task.assignedTo:id,name'])
            ->latest('attempted_at')
            ->paginate(12, ['*'], 'failed_page')
            ->withQueryString();

        return view('admin.operations-reports.index', compact('overdueTasks', 'failedAttempts'));
    }
}
