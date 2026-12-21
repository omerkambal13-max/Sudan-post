<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransferItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'transfer_id', 'shipment_id', 'item_status', 'scanned_out_at',
        'scanned_in_at', 'discrepancy_note',
    ];

    protected function casts(): array
    {
        return [
            'scanned_out_at' => 'datetime',
            'scanned_in_at' => 'datetime',
        ];
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(ShipmentTransfer::class, 'transfer_id');
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
