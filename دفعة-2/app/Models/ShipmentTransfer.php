<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ShipmentTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'transfer_number', 'origin_branch_id', 'destination_branch_id', 'status',
        'transport_mode', 'vehicle_reference', 'dispatched_by', 'received_by',
        'dispatched_at', 'arrived_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'dispatched_at' => 'datetime',
            'arrived_at' => 'datetime',
        ];
    }

    public function originBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'origin_branch_id');
    }

    public function destinationBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'destination_branch_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransferItem::class, 'transfer_id');
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(BranchReceipt::class, 'transfer_id');
    }
}
