<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

class DeliveryConfirmation extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new RuntimeException('تأكيد التسليم append-only ولا يمكن تعديله.');
        });

        static::deleting(function (): void {
            throw new RuntimeException('تأكيد التسليم append-only ولا يمكن حذفه.');
        });
    }

    protected $fillable = [
        'delivery_task_id', 'recipient_name', 'recipient_relation',
        'verification_method', 'otp_verified_at', 'proof_file_path',
        'delivered_at', 'confirmed_by',
    ];

    protected function casts(): array
    {
        return [
            'otp_verified_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function task(): BelongsTo { return $this->belongsTo(DeliveryTask::class, 'delivery_task_id'); }
    public function confirmedBy(): BelongsTo { return $this->belongsTo(User::class, 'confirmed_by'); }
}
