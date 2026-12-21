<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\BranchReceipt;
use App\Models\Branch;
use App\Models\Shipment;
use App\Models\ShipmentTransfer;
use App\Models\TransferItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use RuntimeException;

class TransferService
{
    private const ACTIVE_STATUSES = ['draft', 'ready', 'dispatched', 'arrived'];

    public function createTransfer(User $actor, array $data): ShipmentTransfer
    {
        if ((int) $data['origin_branch_id'] === (int) $data['destination_branch_id']) {
            throw new RuntimeException('لا يمكن أن يكون فرع المصدر والوجهة متطابقين.');
        }

        return DB::transaction(function () use ($actor, $data): ShipmentTransfer {
            $activeBranchCount = Branch::query()
                ->where('is_active', true)
                ->whereKey([$data['origin_branch_id'], $data['destination_branch_id']])
                ->count();
            if ($activeBranchCount !== 2) {
                throw ValidationException::withMessages([
                    'origin_branch_id' => 'يجب اختيار فرعي نقل نشطين.',
                ]);
            }

            $transfer = ShipmentTransfer::create([
                ...$data,
                'transfer_number' => 'TR-' . now()->format('ymd') . '-' . strtoupper(Str::random(8)),
                'status' => 'draft',
            ]);

            $this->log($actor, 'transfer.created', $transfer);

            return $transfer;
        });
    }

    public function addShipment(ShipmentTransfer $transfer, Shipment $shipment, User $actor): TransferItem
    {
        return DB::transaction(function () use ($transfer, $shipment, $actor): TransferItem {
            $transfer->refresh();
            $shipment->refresh();

            if (! in_array($transfer->status, ['draft', 'ready'], true)) {
                throw new RuntimeException('لا يمكن تعديل بيان نقل غير مفتوح.');
            }

            if ((int) $shipment->current_branch_id !== (int) $transfer->origin_branch_id) {
                throw new RuntimeException('الشحنة ليست في فرع مصدر بيان النقل.');
            }

            $conflict = TransferItem::query()
                ->where('shipment_id', $shipment->id)
                ->whereHas('transfer', fn ($query) => $query->whereIn('status', self::ACTIVE_STATUSES))
                ->exists();

            if ($conflict) {
                throw new RuntimeException('الشحنة موجودة في بيان نقل نشط.');
            }

            $item = $transfer->items()->create([
                'shipment_id' => $shipment->id,
                'item_status' => 'pending',
            ]);

            $this->log($actor, 'transfer.item_added', $transfer, ['shipment_id' => $shipment->id]);

            return $item;
        });
    }

    public function dispatch(ShipmentTransfer $transfer, User $actor): ShipmentTransfer
    {
        return DB::transaction(function () use ($transfer, $actor): ShipmentTransfer {
            $transfer->refresh()->load('items');
            $tracking = app(TrackingService::class);

            if ($transfer->status !== 'draft' || $transfer->items->isEmpty()) {
                throw new RuntimeException('لا يمكن إرسال بيان النقل قبل إضافة شحنات إلى بيان مفتوح.');
            }

            $transfer->update([
                'status' => 'dispatched',
                'dispatched_by' => $actor->id,
                'dispatched_at' => now(),
            ]);
            $transfer->items()->update([
                'item_status' => 'scanned_out',
                'scanned_out_at' => now(),
            ]);

            foreach ($transfer->items as $item) {
                $tracking->transition($item->shipment, \App\Enums\ShipmentStatus::InTransit, $actor, [
                    'branch_id' => $transfer->origin_branch_id,
                    'event_description' => 'مغادرة الشحنة ضمن بيان النقل',
                ]);
            }

            $this->log($actor, 'transfer.dispatched', $transfer);

            return $transfer->fresh();
        });
    }

    public function receive(ShipmentTransfer $transfer, User $actor, array $data = []): BranchReceipt
    {
        return DB::transaction(function () use ($transfer, $actor, $data): BranchReceipt {
            $transfer->refresh()->load('items');
            $tracking = app(TrackingService::class);

            if ($transfer->status !== 'dispatched') {
                throw new RuntimeException('لا يمكن استلام بيان غير مرسل.');
            }

            $transfer->update([
                'status' => 'arrived',
                'received_by' => $actor->id,
                'arrived_at' => now(),
            ]);
            $transfer->items()->update([
                'item_status' => 'scanned_in',
                'scanned_in_at' => now(),
            ]);

            foreach ($transfer->items as $item) {
                $tracking->transition($item->shipment, \App\Enums\ShipmentStatus::ArrivedAtDestination, $actor, [
                    'branch_id' => $transfer->destination_branch_id,
                    'event_description' => 'استلام الشحنة في الفرع المستهدف',
                ]);
            }

            $receipt = BranchReceipt::create([
                'branch_id' => $transfer->destination_branch_id,
                'transfer_id' => $transfer->id,
                'received_by' => $actor->id,
                'received_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            $this->log($actor, 'transfer.received', $transfer);

            return $receipt;
        });
    }

    public function close(ShipmentTransfer $transfer, User $actor): ShipmentTransfer
    {
        return DB::transaction(function () use ($transfer, $actor): ShipmentTransfer {
            $transfer->refresh();

            if ($transfer->status !== 'arrived') {
                throw new RuntimeException('لا يمكن إغلاق بيان لم يتم استلامه.');
            }

            $transfer->update(['status' => 'closed']);
            $this->log($actor, 'transfer.closed', $transfer);

            return $transfer->fresh();
        });
    }

    private function log(User $actor, string $action, ShipmentTransfer $transfer, array $newValues = []): void
    {
        ActivityLog::create([
            'user_id' => $actor->id,
            'action' => $action,
            'subject_type' => ShipmentTransfer::class,
            'subject_id' => $transfer->id,
            'new_values' => $newValues,
        ]);
    }
}
