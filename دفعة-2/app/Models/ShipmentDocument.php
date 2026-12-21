<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

class ShipmentDocument extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new RuntimeException('بيانات المستند لا يمكن تعديلها بعد الرفع.');
        });

        static::deleting(function (): void {
            throw new RuntimeException('المستند append-only ولا يمكن حذفه؛ استخدم قيداً تشغيلياً مع إرفاق ملاحظة.');
        });
    }

    protected $fillable = ['shipment_id', 'document_type', 'file_path', 'original_name', 'mime_type', 'uploaded_by'];

    public function shipment(): BelongsTo { return $this->belongsTo(Shipment::class); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
}
