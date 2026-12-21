<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

class Review extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new RuntimeException('التقييم نهائي ولا يمكن تعديله.');
        });

        static::deleting(function (): void {
            throw new RuntimeException('التقييم نهائي ولا يمكن حذفه.');
        });
    }

    protected $fillable = ['shipment_id', 'customer_id', 'rating', 'comment'];

    public function shipment(): BelongsTo { return $this->belongsTo(Shipment::class); }
    public function customer(): BelongsTo { return $this->belongsTo(User::class, 'customer_id'); }
}
