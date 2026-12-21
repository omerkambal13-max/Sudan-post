<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DeliveryTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id', 'branch_id', 'assigned_to', 'assigned_by', 'status',
        'scheduled_at', 'started_at', 'completed_at', 'cod_amount', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'cod_amount' => 'decimal:2',
        ];
    }

    public function shipment(): BelongsTo { return $this->belongsTo(Shipment::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function assignedTo(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function assignedBy(): BelongsTo { return $this->belongsTo(User::class, 'assigned_by'); }
    public function attempts(): HasMany { return $this->hasMany(DeliveryAttempt::class); }
    public function confirmation(): HasOne { return $this->hasOne(DeliveryConfirmation::class); }
}
