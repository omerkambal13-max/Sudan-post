<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\ActivityLog;
use App\Models\Review;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReviewService
{
    public function submit(Shipment $shipment, User $customer, array $data): Review
    {
        return DB::transaction(function () use ($shipment, $customer, $data): Review {
            $shipment = Shipment::query()->whereKey($shipment->id)->lockForUpdate()->firstOrFail();

            if ((int) $shipment->customer_id !== (int) $customer->id) {
                throw new RuntimeException('لا يمكن تقييم شحنة تخص عميلًا آخر.');
            }
            if ($shipment->current_status !== ShipmentStatus::Delivered) {
                throw new RuntimeException('لا يمكن تقييم الشحنة قبل اكتمال التسليم.');
            }
            if ($shipment->review()->exists()) {
                throw new RuntimeException('تم إرسال تقييم لهذه الشحنة مسبقاً.');
            }

            $review = Review::query()->create([
                'shipment_id' => $shipment->id,
                'customer_id' => $customer->id,
                'rating' => (int) $data['rating'],
                'comment' => $data['comment'] ? trim($data['comment']) : null,
            ]);

            ActivityLog::query()->create([
                'user_id' => $customer->id,
                'action' => 'review.submitted',
                'subject_type' => Review::class,
                'subject_id' => $review->id,
                'new_values' => [
                    'shipment_id' => $shipment->id,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                ],
            ]);

            return $review;
        });
    }
}
