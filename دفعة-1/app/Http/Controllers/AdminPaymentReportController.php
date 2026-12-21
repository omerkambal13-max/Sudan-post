<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminPaymentReportController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewPaymentReports');

        $period = $request->string('period')->toString();
        $period = in_array($period, ['7', '30', '90', 'all'], true) ? $period : '30';
        $branchId = $request->integer('branch_id');
        $branchIds = $request->user()->hasRole('super_admin')
            ? null
            : $request->user()->branches()->pluck('branches.id');
        $payments = Payment::query()
            ->with(['shipment:id,tracking_number,current_branch_id', 'branch:id,name_ar', 'shipment.currentBranch:id,name_ar', 'collectedBy:id,name'])
            ->when($branchIds !== null, fn ($query) => $query->where(function ($scope) use ($branchIds): void {
                $scope->whereIn('branch_id', $branchIds)
                    ->orWhere(function ($legacy) use ($branchIds): void {
                        $legacy->whereNull('branch_id')
                            ->whereHas('shipment', fn ($shipmentQuery) => $shipmentQuery->whereIn('current_branch_id', $branchIds));
                    });
            }))
            ->when($branchId > 0, fn ($query) => $query->where(function ($scope) use ($branchId): void {
                $scope->where('branch_id', $branchId)
                    ->orWhere(function ($legacy) use ($branchId): void {
                        $legacy->whereNull('branch_id')
                            ->whereHas('shipment', fn ($shipmentQuery) => $shipmentQuery->where('current_branch_id', $branchId));
                    });
            }))
            ->when($period !== 'all', fn ($query) => $query->where('created_at', '>=', now()->subDays((int) $period)))
            ->latest('created_at');

        $summary = [
            'collected' => (float) (clone $payments)->where('status', 'collected')->sum('amount'),
            'reversed' => (float) (clone $payments)->where('status', 'reversal')->sum('amount'),
            'net' => (float) (clone $payments)->where('status', 'collected')->sum('amount') - (float) (clone $payments)->where('status', 'reversal')->sum('amount'),
            'count' => (clone $payments)->count(),
        ];
        $records = $payments->paginate(15)->withQueryString();
        $branches = Branch::query()
            ->where('is_active', true)
            ->when($branchIds !== null, fn ($query) => $query->whereIn('id', $branchIds))
            ->orderBy('name_ar')
            ->get(['id', 'name_ar', 'code']);

        return view('admin.payment-reports.index', compact('summary', 'records', 'branches', 'period', 'branchId'));
    }
}
