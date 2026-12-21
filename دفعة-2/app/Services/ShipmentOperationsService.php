<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ShipmentOperationsService
{
    public function receiveAtOrigin(Shipment $shipment, User $actor, ?string $notes = null): Shipment
    {
        return $this->transition($shipment, ShipmentStatus::ReceivedAtOrigin, $actor, 'تم استلام الشحنة في فرع المصدر', $notes);
    }

    public function startSorting(Shipment $shipment, User $actor, ?string $notes = null): Shipment
    {
        $branch = $shipment->currentBranch()->with('sortingCenter')->first();
        if (! $branch) {
            throw new RuntimeException('الشحنة لا ترتبط بفرع تشغيلي حالي.');
        }

        $description = 'بدأ فرز الشحنة في الفرع';
        if (! $branch->is_demo) {
            $center = $branch->sortingCenter;
            $capabilities = $center?->capabilities ?? [];
            if (! $center || ! $center->is_active) {
                throw new RuntimeException('لا يمكن بدء الفرز قبل ربط الفرع بمركز فرز نشط.');
            }
            if (! in_array('domestic_sorting', $capabilities, true)
                && ! in_array('international_sorting', $capabilities, true)) {
                throw new RuntimeException('مركز الفرز المرتبط لا يملك قدرة فرز نشطة.');
            }
            $description = "بدأ فرز الشحنة في مركز الفرز {$center->center_code}";
        }

        return $this->transition($shipment, ShipmentStatus::Sorting, $actor, $description, $notes);
    }

    public function markReadyForDispatch(Shipment $shipment, User $actor, ?string $notes = null): Shipment
    {
        return $this->transition($shipment, ShipmentStatus::ReadyForDispatch, $actor, 'أصبحت الشحنة جاهزة للإرسال', $notes);
    }

    public function arriveAtDestination(Shipment $shipment, User $actor, ?string $notes = null): Shipment
    {
        return $this->transition($shipment, ShipmentStatus::ArrivedAtDestination, $actor, 'وصلت الشحنة إلى فرع الوجهة', $notes);
    }

    public function markReadyForDelivery(Shipment $shipment, User $actor, ?string $notes = null): Shipment
    {
        return $this->transition($shipment, ShipmentStatus::ReadyForDelivery, $actor, 'أصبحت الشحنة جاهزة للتوصيل', $notes);
    }

    private function transition(
        Shipment $shipment,
        ShipmentStatus $status,
        User $actor,
        string $description,
        ?string $notes,
    ): Shipment {
        return DB::transaction(function () use ($shipment, $status, $actor, $description, $notes): Shipment {
            app(TrackingService::class)->transition($shipment, $status, $actor, [
                'branch_id' => $shipment->current_branch_id,
                'event_description' => $description,
                'notes' => $notes,
            ]);

            return $shipment->fresh();
        });
    }
}
