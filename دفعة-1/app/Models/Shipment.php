<?php

namespace App\Models;

use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id', 'tracking_number', 'shipment_request_id', 'customer_id', 'service_type_id',
        'origin_branch_id', 'destination_branch_id', 'current_branch_id', 'current_status',
        'sender_name', 'sender_phone', 'sender_email', 'sender_address', 'receiver_name',
        'receiver_phone', 'receiver_email', 'receiver_address', 'contents_description',
        'content_category', 'actual_weight', 'dimensions', 'pieces_count', 'base_fee', 'extra_fee',
        'total_amount', 'currency_code', 'payment_status', 'accepted_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'current_status' => ShipmentStatus::class,
            'dimensions' => 'array',
            'actual_weight' => 'decimal:3',
            'base_fee' => 'decimal:2',
            'extra_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'accepted_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo { return $this->belongsTo(ShipmentRequest::class, 'shipment_request_id'); }
    public function customer(): BelongsTo { return $this->belongsTo(User::class, 'customer_id'); }
    public function serviceType(): BelongsTo { return $this->belongsTo(ServiceType::class); }
    public function originBranch(): BelongsTo { return $this->belongsTo(Branch::class, 'origin_branch_id'); }
    public function destinationBranch(): BelongsTo { return $this->belongsTo(Branch::class, 'destination_branch_id'); }
    public function items(): HasMany { return $this->hasMany(ShipmentItem::class); }
    public function transferItems(): HasMany { return $this->hasMany(TransferItem::class); }
    public function trackingEvents(): HasMany { return $this->hasMany(ShipmentTrackingEvent::class); }
    public function deliveryTasks(): HasMany { return $this->hasMany(DeliveryTask::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function documents(): HasMany { return $this->hasMany(ShipmentDocument::class); }
    public function review(): HasOne { return $this->hasOne(Review::class); }
    public function currentBranch(): BelongsTo { return $this->belongsTo(Branch::class, 'current_branch_id'); }
}
