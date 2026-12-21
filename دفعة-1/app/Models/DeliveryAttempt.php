<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_task_id', 'attempt_number', 'outcome', 'failure_reason',
        'notes', 'attempted_at', 'recorded_by',
    ];

    protected function casts(): array
    {
        return ['attempted_at' => 'datetime'];
    }

    public function task(): BelongsTo { return $this->belongsTo(DeliveryTask::class, 'delivery_task_id'); }
    public function recordedBy(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
}
