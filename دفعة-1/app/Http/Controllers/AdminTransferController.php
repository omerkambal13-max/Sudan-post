<?php

namespace App\Http\Controllers;

use App\Enums\ShipmentStatus;
use App\Http\Requests\AddShipmentToTransferRequest;
use App\Http\Requests\ReceiveShipmentTransferRequest;
use App\Http\Requests\StoreShipmentTransferRequest;
use App\Models\Branch;
use App\Models\Shipment;
use App\Models\ShipmentTransfer;
use App\Services\TransferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminTransferController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewTransfers');

        $status = $request->string('status')->toString();
        $transfers = ShipmentTransfer::query()
            ->with(['originBranch:id,name_ar', 'destinationBranch:id,name_ar'])
            ->withCount('items')
            ->when(! $request->user()->hasRole('super_admin'), function ($query) use ($request): void {
                $branchIds = $request->user()->branches()->pluck('branches.id');
                $query->where(function ($branchQuery) use ($branchIds): void {
                    $branchQuery->whereIn('origin_branch_id', $branchIds)
                        ->orWhereIn('destination_branch_id', $branchIds);
                });
            })
            ->when(in_array($status, ['draft', 'dispatched', 'arrived', 'closed'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.transfers.index', compact('transfers', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('admin.manageTransfers');
        $branches = $this->accessibleBranches(request()->user());

        return view('admin.transfers.create', compact('branches'));
    }

    public function store(StoreShipmentTransferRequest $request, TransferService $transferService): RedirectResponse
    {
        Gate::authorize('admin.manageTransfers');
        $this->ensureTransferBranchesAccessible($request->user(), (int) $request->validated('origin_branch_id'), (int) $request->validated('destination_branch_id'));
        $transfer = $transferService->createTransfer($request->user(), $request->validated());

        return redirect()->route('admin.transfers.show', $transfer)->with('success', 'تم إنشاء بيان النقل. أضف الشحنات قبل الإرسال.');
    }

    public function show(ShipmentTransfer $transfer): View
    {
        Gate::authorize('admin.viewTransfers');
        $this->ensureTransferAccessible(request()->user(), $transfer);
        $transfer->load(['originBranch', 'destinationBranch', 'items.shipment', 'receipt']);
        $availableShipments = Shipment::query()
            ->where('current_branch_id', $transfer->origin_branch_id)
            ->where('current_status', ShipmentStatus::ReadyForDispatch)
            ->whereDoesntHave('transferItems', fn ($query) => $query->whereHas('transfer', fn ($transferQuery) => $transferQuery->whereIn('status', ['draft', 'ready', 'dispatched', 'arrived'])))
            ->orderBy('tracking_number')
            ->get(['id', 'tracking_number', 'receiver_name', 'actual_weight']);

        return view('admin.transfers.show', compact('transfer', 'availableShipments'));
    }

    public function addShipment(
        AddShipmentToTransferRequest $request,
        ShipmentTransfer $transfer,
        TransferService $transferService,
    ): RedirectResponse {
        Gate::authorize('admin.manageTransfers');
        $this->ensureTransferAccessible($request->user(), $transfer);
        $shipment = Shipment::query()->findOrFail($request->validated('shipment_id'));
        $transferService->addShipment($transfer, $shipment, $request->user());

        return back()->with('success', 'تمت إضافة الشحنة إلى بيان النقل.');
    }

    public function dispatch(ShipmentTransfer $transfer, Request $request, TransferService $transferService): RedirectResponse
    {
        Gate::authorize('admin.manageTransfers');
        $this->ensureTransferAccessible($request->user(), $transfer);
        $transferService->dispatch($transfer, $request->user());

        return back()->with('success', 'تم إرسال بيان النقل وتسجيل مغادرة الشحنات.');
    }

    public function receive(
        ReceiveShipmentTransferRequest $request,
        ShipmentTransfer $transfer,
        TransferService $transferService,
    ): RedirectResponse {
        Gate::authorize('admin.manageTransfers');
        $this->ensureTransferAccessible($request->user(), $transfer);
        $transferService->receive($transfer, $request->user(), $request->validated());

        return back()->with('success', 'تم استلام بيان النقل وتحديث مواقع الشحنات.');
    }

    public function close(ShipmentTransfer $transfer, Request $request, TransferService $transferService): RedirectResponse
    {
        Gate::authorize('admin.manageTransfers');
        $this->ensureTransferAccessible($request->user(), $transfer);
        $transferService->close($transfer, $request->user());

        return back()->with('success', 'تم إغلاق بيان النقل.');
    }

    private function accessibleBranches(\App\Models\User $user)
    {
        return Branch::query()
            ->where('is_active', true)
            ->when(! $user->hasRole('super_admin'), fn ($query) => $query->whereIn('id', $user->branches()->pluck('branches.id')))
            ->orderBy('name_ar')
            ->get(['id', 'name_ar', 'code']);
    }

    private function ensureTransferBranchesAccessible(\App\Models\User $user, int $originBranchId, int $destinationBranchId): void
    {
        abort_unless(
            $user->hasRole('super_admin')
            || ($user->canOperateBranch($originBranchId) && $user->canOperateBranch($destinationBranchId)),
            403,
            'لا تملك نطاق الفروع المطلوب لهذه العملية.',
        );
    }

    private function ensureTransferAccessible(\App\Models\User $user, ShipmentTransfer $transfer): void
    {
        $this->ensureTransferBranchesAccessible($user, (int) $transfer->origin_branch_id, (int) $transfer->destination_branch_id);
    }
}
