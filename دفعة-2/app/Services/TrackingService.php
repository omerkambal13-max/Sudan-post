<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\ActivityLog;
use App\Models\Shipment;
use App\Models\ShipmentStatus as ShipmentStatusModel;
use App\Models\ShipmentTrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use App\Notifications\ShipmentStatusNotification;

class TrackingService
{
    private const TRANSITIONS = [
        'accepted' => ['received_at_origin'],
        'received_at_origin' => ['sorting'],
        'sorting' => ['ready_for_dispatch'],
        'ready_for_dispatch' => ['in_transit'],
        'in_transit' => ['arrived_at_destination'],
        'arrived_at_destination' => ['ready_for_delivery'],
        'ready_for_delivery' => ['out_for_delivery'],
        'out_for_delivery' => ['delivered', 'delivery_failed'],
        'delivery_failed' => ['out_for_delivery', 'returned_to_sender', 'exception'],
    ];

    public function transition(
        Shipment $shipment,
        ShipmentStatus $nextStatus,
        ?User $performedBy = null,
        array $context = [],
    ): ShipmentTrackingEvent {
        return DB::transaction(function () use ($shipment, $nextStatus, $performedBy, $context): ShipmentTrackingEvent {
            $shipment->refresh();
            $currentStatus = $shipment->current_status instanceof ShipmentStatus
                ? $shipment->current_status->value
                : (string) $shipment->current_status;

            if (! in_array($nextStatus->value, self::TRANSITIONS[$currentStatus] ?? [], true)) {
                throw new RuntimeException("الانتقال من {$currentStatus} إلى {$nextStatus->value} غير مسموح.");
            }

            $status = ShipmentStatusModel::query()
                ->where('code', $nextStatus->value)
                ->where('is_active', true)
                ->firstOrFail();

            $oldValues = ['current_status' => $currentStatus];
            $shipment->current_status = $nextStatus;
            if (array_key_exists('branch_id', $context)) {
                $shipment->current_branch_id = $context['branch_id'];
            }
            if ($nextStatus === ShipmentStatus::Delivered) {
                $shipment->delivered_at = now();
            }
            $shipment->save();

            $event = ShipmentTrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status_id' => $status->id,
                'branch_id' => $context['branch_id'] ?? $shipment->current_branch_id,
                'performed_by' => $performedBy?->id,
                'event_description' => $context['event_description'] ?? null,
                'notes' => $context['notes'] ?? null,
                'latitude' => $context['latitude'] ?? null,
                'longitude' => $context['longitude'] ?? null,
                'occurred_at' => $context['occurred_at'] ?? now(),
            ]);

            ActivityLog::create([
                'user_id' => $performedBy?->id,
                'action' => 'shipment.status_changed',
                'subject_type' => Shipment::class,
                'subject_id' => $shipment->id,
                'old_values' => $oldValues,
                'new_values' => ['current_status' => $nextStatus->value],
                'ip_address' => $context['ip_address'] ?? null,
                'user_agent' => $context['user_agent'] ?? null,
            ]);

            if ($shipment->customer_id) {
                $customer = User::query()->find($shipment->customer_id);
                $customer?->notify(new ShipmentStatusNotification(
                    $shipment->fresh(),
                    $this->statusLabel($nextStatus),
                ));
            }

            return $event;
        });
    }

    private function statusLabel(ShipmentStatus $status): string
    {
        return [
            'received_at_origin' => 'تم استلامها في فرع المصدر',
            'sorting' => 'بدأ فرز الشحنة',
            'ready_for_dispatch' => 'أصبحت جاهزة للإرسال',
            'in_transit' => 'أصبحت قيد النقل',
            'arrived_at_destination' => 'وصلت إلى فرع الوجهة',
            'ready_for_delivery' => 'أصبحت جاهزة للتوصيل',
            'out_for_delivery' => 'خرجت للتوصيل',
            'delivered' => 'تم تسليم الشحنة',
            'delivery_failed' => 'تعذر تسليم الشحنة',
            'returned_to_sender' => 'تمت إرجاع الشحنة للمرسل',
            'exception' => 'حالة الشحنة استثنائية',
        ][$status->value] ?? $status->value;
    }
}
