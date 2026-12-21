<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Payment;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class PaymentService
{
    public function collectCash(Shipment $shipment, User $collector, array $data): Payment
    {
        return DB::transaction(function () use ($shipment, $collector, $data): Payment {
            $amount = (float) ($data['amount'] ?? $shipment->total_amount);
            if ($amount <= 0) {
                throw new RuntimeException('مبلغ التحصيل يجب أن يكون أكبر من صفر.');
            }

            $alreadyCollected = Payment::query()
                ->where('shipment_id', $shipment->id)
                ->where('status', 'collected')
                ->exists();
            if ($alreadyCollected) {
                throw new RuntimeException('تم تحصيل دفعة للشحنة مسبقاً.');
            }

            $payment = Payment::create([
                'shipment_id' => $shipment->id,
                'branch_id' => $shipment->current_branch_id,
                'receipt_number' => 'RC-' . now()->format('ymd') . '-' . strtoupper(Str::random(8)),
                'amount' => $amount,
                'currency_code' => $shipment->currency_code,
                'method' => 'cash',
                'status' => 'collected',
                'collected_at' => now(),
                'collected_by' => $collector->id,
                'notes' => $data['notes'] ?? null,
            ]);

            $shipment->update(['payment_status' => 'paid']);
            $this->log($collector, 'payment.collected', $payment);

            return $payment;
        });
    }

    public function reverse(Payment $payment, User $actor, string $reason): Payment
    {
        return DB::transaction(function () use ($payment, $actor, $reason): Payment {
            $payment->refresh();
            if ($payment->status !== 'collected') {
                throw new RuntimeException('لا يمكن عكس دفعة غير محصلة.');
            }
            if ($reason === '') {
                throw new RuntimeException('سبب العكس المالي مطلوب.');
            }

            $payment->update(['status' => 'reversed', 'notes' => trim(($payment->notes ? $payment->notes . "\n" : '') . 'سبب العكس: ' . $reason)]);
            $reversal = Payment::create([
                'shipment_id' => $payment->shipment_id,
                'branch_id' => $payment->branch_id,
                'receipt_number' => 'RV-' . now()->format('ymd') . '-' . strtoupper(Str::random(8)),
                'amount' => $payment->amount,
                'currency_code' => $payment->currency_code,
                'method' => $payment->method,
                'status' => 'reversal',
                'collected_at' => now(),
                'collected_by' => $actor->id,
                'notes' => $reason,
                'reversed_payment_id' => $payment->id,
            ]);

            $payment->shipment()->update(['payment_status' => 'unpaid']);
            $this->log($actor, 'payment.reversed', $reversal);

            return $reversal;
        });
    }

    private function log(User $actor, string $action, Payment $payment): void
    {
        ActivityLog::create([
            'user_id' => $actor->id,
            'action' => $action,
            'subject_type' => Payment::class,
            'subject_id' => $payment->id,
        ]);
    }
}
