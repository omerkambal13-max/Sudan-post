<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

class ShipmentTrackingEvent extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new RuntimeException('سجل التتبع append-only ولا يمكن تعديله.');
        });

        static::deleting(function (): void {
            throw new RuntimeException('سجل التتبع append-only ولا يمكن حذفه.');
        });
    }

    protected $fillable = [
        'shipment_id',
        'status_id',
        'branch_id',
        'performed_by',
        'event_description',
        'notes',
        'latitude',
        'longitude',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'occurred_at' => 'datetime',
        ];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(ShipmentStatus::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
