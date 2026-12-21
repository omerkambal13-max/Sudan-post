<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ShipmentRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id', 'customer_id', 'service_type_id', 'origin_branch_id', 'destination_branch_id',
        'sender_name', 'sender_phone', 'sender_email', 'sender_state_id', 'sender_city_id',
        'sender_address', 'receiver_name', 'receiver_phone', 'receiver_email', 'receiver_state_id',
        'receiver_city_id', 'receiver_address', 'contents_description', 'content_category',
        'declared_weight', 'dimensions', 'pieces_count', 'estimated_amount', 'currency_code',
        'status', 'submitted_at',
    ];

    protected function casts(): array
    {
        return ['dimensions' => 'array', 'declared_weight' => 'decimal:3', 'estimated_amount' => 'decimal:2', 'submitted_at' => 'datetime'];
    }

    public function customer(): BelongsTo { return $this->belongsTo(User::class, 'customer_id'); }
    public function serviceType(): BelongsTo { return $this->belongsTo(ServiceType::class); }
    public function originBranch(): BelongsTo { return $this->belongsTo(Branch::class, 'origin_branch_id'); }
    public function destinationBranch(): BelongsTo { return $this->belongsTo(Branch::class, 'destination_branch_id'); }
    public function shipment(): HasOne { return $this->hasOne(Shipment::class); }
}
