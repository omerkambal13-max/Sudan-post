<?php

namespace App\Http\Controllers;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Models\ShipmentTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewDashboard');

        $period = $request->string('period')->toString();
        $period = in_array($period, ['7', '30', '90', 'all'], true) ? $period : '30';
        $branchIds = $request->user()->hasRole('super_admin')
            ? null
            : $request->user()->branches()->pluck('branches.id');
        $shipments = Shipment::query()
            ->when($branchIds !== null, fn ($query) => $query->whereIn('current_branch_id', $branchIds))
            ->when($period !== 'all', fn ($query) => $query->where('created_at', '>=', now()->subDays((int) $period)));
        $transfers = ShipmentTransfer::query()
            ->when($branchIds !== null, fn ($query) => $query->where(function ($branchQuery) use ($branchIds): void {
                $branchQuery->whereIn('origin_branch_id', $branchIds)
                    ->orWhereIn('destination_branch_id', $branchIds);
            }))
            ->when($period !== 'all', fn ($query) => $query->where('created_at', '>=', now()->subDays((int) $period)));

        $summary = [
            'total_shipments' => (clone $shipments)->count(),
            'ready_for_dispatch' => (clone $shipments)->where('current_status', ShipmentStatus::ReadyForDispatch)->count(),
            'in_transit' => (clone $shipments)->where('current_status', ShipmentStatus::InTransit)->count(),
            'delivered' => (clone $shipments)->where('current_status', ShipmentStatus::Delivered)->count(),
            'active_transfers' => (clone $transfers)->whereIn('status', ['draft', 'dispatched', 'arrived'])->count(),
        ];
        $recentShipments = (clone $shipments)
            ->with(['originBranch:id,name_ar', 'destinationBranch:id,name_ar'])
            ->latest()
            ->limit(8)
            ->get(['id', 'tracking_number', 'current_status', 'origin_branch_id', 'destination_branch_id', 'created_at']);

        return view('admin.dashboard', compact('summary', 'recentShipments', 'period'));
    }
}
