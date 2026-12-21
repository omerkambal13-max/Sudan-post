<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\StoreReviewRequest;
use App\Services\ReviewService;
use App\Models\ShipmentRequest as ShipmentRequestModel;
use App\Models\ServiceType;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;
use App\Http\Requests\StoreShipmentDocumentRequest;
use App\Services\ShipmentDocumentService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\ShipmentDocument;
use App\Enums\ShipmentStatus;

class CustomerShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $shipmentRequests = ShipmentRequestModel::query()
            ->where('customer_id', $request->user()->id)
            ->with(['serviceType:id,name_ar', 'originBranch:id,name_ar', 'destinationBranch:id,name_ar', 'shipment:id,shipment_request_id,tracking_number,current_status'])
            ->latest()
            ->paginate(8);

        return view('customer.dashboard', compact('shipmentRequests'));
    }

    public function create(): View
    {
        Gate::authorize('create', ShipmentRequestModel::class);
        $serviceTypes = ServiceType::query()
            ->where('is_active', true)
            ->orderBy('name_ar')
            ->get(['id', 'name_ar', 'max_weight_kg']);

        return view('customer.shipments.create', compact('serviceTypes'));
    }

    public function store(StoreShipmentRequest $request, ShipmentService $shipmentService): RedirectResponse
    {
        $shipmentRequest = $shipmentService->createRequest($request->user(), $request->validated());

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'تم إرسال طلب الشحن للمراجعة بنجاح.');
    }

    public function show(Request $request, ShipmentRequestModel $shipmentRequest): View
    {
        Gate::authorize('view', $shipmentRequest);
        $shipmentRequest->load([
            'serviceType',
            'originBranch',
            'destinationBranch',
            'shipment.trackingEvents.status',
            'shipment.trackingEvents.branch',
            'shipment.trackingEvents' => fn ($query) => $query->with(['status:id,code,name_ar', 'branch:id,name_ar'])->latest('occurred_at'),
            'shipment.review',
            'shipment.documents' => fn ($query) => $query->latest(),
        ]);

        $shipmentStatusLabel = $shipmentRequest->shipment
            ? $this->shipmentStatusLabel($shipmentRequest->shipment->current_status)
            : 'بانتظار المراجعة';

        return view('customer.shipments.show', compact('shipmentRequest', 'shipmentStatusLabel'));
    }

    public function uploadDocument(
        StoreShipmentDocumentRequest $request,
        ShipmentRequestModel $shipmentRequest,
        ShipmentDocumentService $documentService,
    ): RedirectResponse {
        Gate::authorize('view', $shipmentRequest);
        if (! $shipmentRequest->shipment) {
            return back()->withErrors(['document' => 'لا توجد شحنة صادرة لهذا الطلب بعد.']);
        }

        $documentService->upload(
            $shipmentRequest->shipment,
            $request->user(),
            $request->validated('document_type'),
            $request->file('document'),
        );

        return back()->with('success', 'تم رفع المستند إلى ملف الشحنة.');
    }

    public function downloadDocument(
        Request $request,
        ShipmentRequestModel $shipmentRequest,
        ShipmentDocument $document,
    ): StreamedResponse {
        Gate::authorize('view', $shipmentRequest);
        $shipment = $shipmentRequest->shipment;
        abort_unless($shipment && (int) $document->shipment_id === (int) $shipment->id, 404);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404, 'ملف المستند غير متاح.');

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    private function shipmentStatusLabel(ShipmentStatus $status): string
    {
        return [
            'pending_review' => 'بانتظار المراجعة',
            'accepted' => 'مقبولة',
            'received_at_origin' => 'مستلمة في المصدر',
            'sorting' => 'قيد الفرز',
            'ready_for_dispatch' => 'جاهزة للإرسال',
            'in_transit' => 'قيد النقل',
            'arrived_at_destination' => 'وصلت إلى الوجهة',
            'ready_for_delivery' => 'جاهزة للتوصيل',
            'out_for_delivery' => 'خرجت للتوصيل',
            'delivered' => 'تم التسليم',
            'delivery_failed' => 'تعذر التسليم',
            'returned_to_sender' => 'مرتجعة للمرسل',
            'exception' => 'استثناء',
        ][$status->value] ?? $status->value;
    }

    public function review(
        StoreReviewRequest $request,
        ShipmentRequestModel $shipmentRequest,
        ReviewService $reviewService,
    ): RedirectResponse {
        Gate::authorize('view', $shipmentRequest);

        if (! $shipmentRequest->shipment) {
            return back()->withErrors(['review' => 'لا توجد شحنة صادرة لهذا الطلب بعد.']);
        }

        try {
            $reviewService->submit($shipmentRequest->shipment, $request->user(), $request->validated());
        } catch (RuntimeException $exception) {
            return back()->withErrors(['review' => $exception->getMessage()]);
        }

        return back()->with('success', 'تم إرسال تقييمك النهائي للشحنة.');
    }
}
