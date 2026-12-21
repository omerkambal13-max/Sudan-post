<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id', 'branch_id', 'receipt_number', 'amount', 'currency_code', 'method',
        'status', 'collected_at', 'collected_by', 'external_reference',
        'notes', 'reversed_payment_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'collected_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (): void {
            throw new RuntimeException('لا يمكن حذف سجل دفع؛ استخدم العكس المالي.');
        });
    }

    public function shipment(): BelongsTo { return $this->belongsTo(Shipment::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function collectedBy(): BelongsTo { return $this->belongsTo(User::class, 'collected_by'); }
    public function reversedPayment(): BelongsTo { return $this->belongsTo(self::class, 'reversed_payment_id'); }
}
