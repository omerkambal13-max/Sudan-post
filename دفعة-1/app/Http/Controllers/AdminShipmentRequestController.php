<?php

namespace App\Http\Controllers;

use App\Http\Requests\AcceptShipmentRequest;
use App\Enums\ShipmentStatus;
use App\Models\Branch;
use App\Models\ShipmentRequest;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminShipmentRequestController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewShipmentRequests');

        $status = $request->string('status')->toString();
        $branchIds = $request->user()->hasRole('super_admin')
            ? null
            : $request->user()->branches()->pluck('branches.id');
        $shipmentRequestsQuery = ShipmentRequest::query()
            ->with(['customer:id,name,phone', 'serviceType:id,name_ar'])
            ->when($branchIds !== null, fn ($query) => $query->where(function ($scope) use ($branchIds): void {
                $scope->whereIn('origin_branch_id', $branchIds)
                    ->orWhereIn('destination_branch_id', $branchIds);
            }));
        $summaryQuery = clone $shipmentRequestsQuery;
        $shipmentRequests = $shipmentRequestsQuery
            ->when(in_array($status, ['pending_review', ShipmentStatus::Accepted->value], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $summary = [
            'total' => (clone $summaryQuery)->count(),
            'pending_review' => (clone $summaryQuery)->where('status', ShipmentStatus::PendingReview->value)->count(),
            'accepted' => (clone $summaryQuery)->where('status', ShipmentStatus::Accepted->value)->count(),
        ];

        return view('admin.shipment-requests.index', compact('shipmentRequests', 'summary', 'status'));
    }

    public function show(ShipmentRequest $shipmentRequest): View
    {
        Gate::authorize('admin.viewShipmentRequests');
        abort_unless(
            request()->user()->hasRole('super_admin')
            || request()->user()->canOperateBranch((int) $shipmentRequest->origin_branch_id)
            || request()->user()->canOperateBranch((int) $shipmentRequest->destination_branch_id),
            403,
            'لا تملك نطاق طلب الشحن.',
        );
        $shipmentRequest->load([
            'customer:id,name,phone,email',
            'serviceType',
            'originBranch',
            'destinationBranch',
            'shipment:id,shipment_request_id,tracking_number,base_fee,extra_fee,total_amount,currency_code',
        ]);
        $branchIds = request()->user()->hasRole('super_admin')
            ? null
            : request()->user()->branches()->pluck('branches.id');
        $branches = Branch::query()
            ->where('is_active', true)
            ->when($branchIds !== null, fn ($query) => $query->whereIn('id', $branchIds))
            ->orderBy('name_ar')
            ->get(['id', 'name_ar', 'code']);

        return view('admin.shipment-requests.show', compact('shipmentRequest', 'branches'));
    }

    public function accept(
        AcceptShipmentRequest $request,
        ShipmentRequest $shipmentRequest,
        ShipmentService $shipmentService,
    ): RedirectResponse {
        Gate::authorize('admin.acceptShipmentRequest', $shipmentRequest);
        $shipmentService->acceptRequest(
            $shipmentRequest,
            $request->user(),
            (int) $request->validated('origin_branch_id'),
            (int) $request->validated('destination_branch_id'),
        );

        return redirect()
            ->route('admin.shipment-requests.show', $shipmentRequest)
            ->with('success', 'تم قبول الطلب وإصدار رقم التتبع.');
    }
}
