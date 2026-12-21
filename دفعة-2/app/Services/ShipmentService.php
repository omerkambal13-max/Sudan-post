<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\Branch;
use App\Models\Shipment;
use App\Models\ShipmentRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ShipmentService
{
    public function __construct(private readonly PricingService $pricingService) {}

    public function createRequest(User $customer, array $data): ShipmentRequest
    {
        return DB::transaction(fn () => ShipmentRequest::create([
            ...$data,
            'customer_id' => $customer->id,
            'estimated_amount' => null,
            'public_id' => (string) Str::ulid(),
            'status' => ShipmentStatus::PendingReview->value,
            'submitted_at' => now(),
            'currency_code' => 'SDG',
        ]));
    }

    public function acceptRequest(
        ShipmentRequest $request,
        User $reviewer,
        int $originBranchId,
        int $destinationBranchId,
    ): Shipment
    {
        return DB::transaction(function () use ($request, $reviewer, $originBranchId, $destinationBranchId): Shipment {
            $request = ShipmentRequest::query()->lockForUpdate()->findOrFail($request->id);
            if ($request->status !== ShipmentStatus::PendingReview->value) {
                throw new RuntimeException('لا يمكن قبول طلب في حالته الحالية.');
            }

            $branches = Branch::query()
                ->where('is_active', true)
                ->whereKey([$originBranchId, $destinationBranchId])
                ->get()
                ->keyBy('id');
            $originBranch = $branches->get($originBranchId);
            $destinationBranch = $branches->get($destinationBranchId);
            if (! $originBranch || ! $destinationBranch || $originBranchId === $destinationBranchId) {
                throw new RuntimeException('اختر فرعي مصدر ووجهة نشطين ومختلفين.');
            }

            $quote = $this->pricingService->quote(
                (int) $request->service_type_id,
                (string) $request->declared_weight,
                $originBranch->state_id ? (int) $originBranch->state_id : null,
                $destinationBranch->state_id ? (int) $destinationBranch->state_id : null,
            );
            $tracking = 'SD' . now()->format('ymd') . strtoupper(Str::random(8));
            $shipment = Shipment::create([
                'public_id' => (string) Str::ulid(),
                'tracking_number' => $tracking,
                'shipment_request_id' => $request->id,
                'customer_id' => $request->customer_id,
                'service_type_id' => $request->service_type_id,
                'origin_branch_id' => $originBranch->id,
                'destination_branch_id' => $destinationBranch->id,
                'current_branch_id' => $originBranch->id,
                'current_status' => ShipmentStatus::Accepted,
                'sender_name' => $request->sender_name,
                'sender_phone' => $request->sender_phone,
                'sender_email' => $request->sender_email,
                'sender_address' => $request->sender_address,
                'receiver_name' => $request->receiver_name,
                'receiver_phone' => $request->receiver_phone,
                'receiver_email' => $request->receiver_email,
                'receiver_address' => $request->receiver_address,
                'contents_description' => $request->contents_description,
                'content_category' => $request->content_category,
                'actual_weight' => $request->declared_weight,
                'dimensions' => $request->dimensions,
                'pieces_count' => $request->pieces_count,
                'base_fee' => $quote['base_fee'],
                'extra_fee' => $quote['extra_fee'],
                'total_amount' => $quote['total_amount'],
                'currency_code' => $quote['currency_code'],
                'accepted_at' => now(),
                'created_by' => $reviewer->id,
            ]);

            $request->update([
                'origin_branch_id' => $originBranch->id,
                'destination_branch_id' => $destinationBranch->id,
                'estimated_amount' => $quote['total_amount'],
                'currency_code' => $quote['currency_code'],
                'status' => ShipmentStatus::Accepted->value,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            return $shipment;
        });
    }
}
