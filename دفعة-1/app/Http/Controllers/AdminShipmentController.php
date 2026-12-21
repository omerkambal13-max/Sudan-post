<?php

namespace App\Http\Controllers;

use App\Enums\ShipmentStatus;
use App\Http\Requests\AssignDeliveryTaskRequest;
use App\Http\Requests\ShipmentOperationRequest;
use App\Models\User;
use App\Services\DeliveryService;
use App\Http\Requests\StoreShipmentDocumentRequest;
use App\Services\ShipmentDocumentService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Shipment;
use App\Services\ShipmentOperationsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminShipmentController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewShipments');

        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $branchIds = $request->user()->hasRole('super_admin')
            ? null
            : $request->user()->branches()->pluck('branches.id');
        $shipments = Shipment::query()
            ->with(['originBranch:id,name_ar', 'destinationBranch:id,name_ar'])
            ->when($branchIds !== null, fn ($query) => $query->whereIn('current_branch_id', $branchIds))
            ->when($search !== '', fn ($query) => $query->where('tracking_number', 'like', '%' . $search . '%'))
            ->when(in_array($status, array_column(ShipmentStatus::cases(), 'value'), true), fn ($query) => $query->where('current_status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statuses = collect(ShipmentStatus::cases())->mapWithKeys(fn (ShipmentStatus $item) => [
            $item->value => [
                'label' => $this->statusLabel($item),
                'value' => $item->value,
            ],
        ]);

        return view('admin.shipments.index', compact('shipments', 'search', 'status', 'statuses'));
    }

    public function show(Request $request, Shipment $shipment): View
    {
        Gate::authorize('admin.viewShipments');
        $this->ensureShipmentAccessible($request, $shipment);
        $shipment->load([
            'originBranch',
            'destinationBranch',
            'payments' => fn ($query) => $query->with('collectedBy:id,name')->latest('collected_at'),
            'deliveryTasks' => fn ($query) => $query->whereIn('status', ['assigned', 'in_progress'])->with('assignedTo:id,name'),
            'documents' => fn ($query) => $query->with('uploader:id,name')->latest(),
            'trackingEvents' => fn ($query) => $query
                ->with(['status:id,code,name_ar', 'branch:id,name_ar'])
                ->latest('occurred_at'),
        ]);

        $statusLabel = $this->statusLabel($shipment->current_status);

        $drivers = User::query()
            ->where('account_type', 'employee')
            ->where('is_active', true)
            ->whereHas('branches', fn ($query) => $query->whereKey($shipment->current_branch_id))
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.shipments.show', compact('shipment', 'statusLabel', 'drivers'));
    }

    public function receiveAtOrigin(
        ShipmentOperationRequest $request,
        Shipment $shipment,
        ShipmentOperationsService $operations,
    ): RedirectResponse {
        Gate::authorize('admin.manageShipmentOperations');
        $this->ensureShipmentAccessible($request, $shipment);
        $operations->receiveAtOrigin($shipment, $request->user(), $request->validated('notes'));

        return back()->with('success', 'تم تسجيل استلام الشحنة في فرع المصدر.');
    }

    public function startSorting(
        ShipmentOperationRequest $request,
        Shipment $shipment,
        ShipmentOperationsService $operations,
    ): RedirectResponse {
        Gate::authorize('admin.manageShipmentOperations');
        $this->ensureShipmentAccessible($request, $shipment);
        $operations->startSorting($shipment, $request->user(), $request->validated('notes'));

        return back()->with('success', 'تم بدء فرز الشحنة.');
    }

    public function markReadyForDispatch(
        ShipmentOperationRequest $request,
        Shipment $shipment,
        ShipmentOperationsService $operations,
    ): RedirectResponse {
        Gate::authorize('admin.manageShipmentOperations');
        $this->ensureShipmentAccessible($request, $shipment);
        $operations->markReadyForDispatch($shipment, $request->user(), $request->validated('notes'));

        return back()->with('success', 'تم تجهيز الشحنة للإرسال.');
    }

    public function arriveAtDestination(
        ShipmentOperationRequest $request,
        Shipment $shipment,
        ShipmentOperationsService $operations,
    ): RedirectResponse {
        Gate::authorize('admin.manageShipmentOperations');
        $this->ensureShipmentAccessible($request, $shipment);
        $operations->arriveAtDestination($shipment, $request->user(), $request->validated('notes'));

        return back()->with('success', 'تم تسجيل وصول الشحنة إلى فرع الوجهة.');
    }

    public function readyForDelivery(
        ShipmentOperationRequest $request,
        Shipment $shipment,
        ShipmentOperationsService $operations,
    ): RedirectResponse {
        Gate::authorize('admin.manageShipmentOperations');
        $this->ensureShipmentAccessible($request, $shipment);
        $operations->markReadyForDelivery($shipment, $request->user(), $request->validated('notes'));

        return back()->with('success', 'تم تجهيز الشحنة للتوصيل.');
    }

    public function assignDelivery(
        AssignDeliveryTaskRequest $request,
        Shipment $shipment,
        DeliveryService $deliveryService,
    ): RedirectResponse {
        Gate::authorize('admin.manageShipmentOperations');
        $this->ensureShipmentAccessible($request, $shipment);
        $driver = User::query()->findOrFail($request->validated('assigned_to'));
        abort_unless(
            $driver->account_type === 'employee'
            && $driver->is_active
            && $driver->canOperateBranch((int) $shipment->current_branch_id),
            403,
            'موظف التوصيل لا ينتمي إلى فرع الشحنة.',
        );
        $deliveryService->assign($shipment, $driver, $request->user(), $request->validated());

        return back()->with('success', 'تم تعيين مهمة التوصيل.');
    }

    public function uploadDocument(
        StoreShipmentDocumentRequest $request,
        Shipment $shipment,
        ShipmentDocumentService $documentService,
    ): RedirectResponse {
        Gate::authorize('admin.manageShipmentOperations');
        $this->ensureShipmentAccessible($request, $shipment);
        $documentService->upload(
            $shipment,
            $request->user(),
            $request->validated('document_type'),
            $request->file('document'),
        );

        return back()->with('success', 'تم رفع المستند وحفظ بياناته في السجل.');
    }

    public function downloadDocument(
        Request $request,
        Shipment $shipment,
        \App\Models\ShipmentDocument $document,
    ): StreamedResponse {
        Gate::authorize('admin.viewShipments');
        $this->ensureShipmentAccessible($request, $shipment);
        abort_unless((int) $document->shipment_id === (int) $shipment->id, 404);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404, 'ملف المستند غير متاح.');

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    private function ensureShipmentAccessible(Request $request, Shipment $shipment): void
    {
        abort_unless(
            $request->user()->hasRole('super_admin')
            || $request->user()->branches()->whereKey($shipment->current_branch_id)->exists(),
            403,
            'لا تملك نطاق الفرع المطلوب.',
        );
    }

    private function statusLabel(ShipmentStatus $status): string
    {
        return [
            'pending_review' => 'بانتظار المراجعة',
            'accepted' => 'مقبولة',
            'received_at_origin' => 'مستلمة في المصدر',
            'sorting' => 'قيد الفرز',
            'ready_for_dispatch' => 'جاهزة للإرسال',
            'in_transit' => 'قيد النقل',
            'arrived_at_destination' => 'وصلت للوجهة',
            'ready_for_delivery' => 'جاهزة للتوصيل',
            'out_for_delivery' => 'خرجت للتوصيل',
            'delivered' => 'تم التسليم',
            'delivery_failed' => 'تعذر التسليم',
            'returned_to_sender' => 'مرتجعة للمرسل',
            'exception' => 'استثناء',
        ][$status->value] ?? $status->value;
    }
}
