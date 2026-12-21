<?php

namespace App\Notifications;

use App\Models\Shipment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShipmentStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Shipment $shipment,
        private readonly string $statusLabel,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $url = $this->shipment->shipment_request_id
            ? route('customer.shipments.show', $this->shipment->shipment_request_id)
            : route('notifications.index');

        return [
            'title' => 'تحديث حالة الشحنة',
            'body' => "الشحنة {$this->shipment->tracking_number}: {$this->statusLabel}",
            'shipment_id' => $this->shipment->id,
            'tracking_number' => $this->shipment->tracking_number,
            'status' => $this->shipment->current_status->value,
            'url' => $url,
            'type' => 'shipment_status',
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
