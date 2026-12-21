<?php

namespace App\Http\Controllers;

use App\Http\Requests\CollectCashPaymentRequest;
use App\Http\Requests\ReversePaymentRequest;
use App\Models\Payment;
use App\Models\Shipment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminPaymentController extends Controller
{
    public function collect(
        CollectCashPaymentRequest $request,
        Shipment $shipment,
        PaymentService $paymentService,
    ): RedirectResponse {
        Gate::authorize('admin.managePayments');
        $this->ensureShipmentAccessible($request, $shipment);
        $paymentService->collectCash($shipment, $request->user(), $request->validated());

        return back()->with('success', 'تم تسجيل التحصيل النقدي وإصدار الإيصال.');
    }

    public function reverse(
        ReversePaymentRequest $request,
        Payment $payment,
        PaymentService $paymentService,
    ): RedirectResponse {
        Gate::authorize('admin.managePayments');
        $payment->load('shipment');
        $this->ensureShipmentAccessible($request, $payment->shipment);
        $paymentService->reverse($payment, $request->user(), $request->validated('reason'));

        return back()->with('success', 'تم عكس الدفعة مع حفظ سجلها المالي.');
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
}
