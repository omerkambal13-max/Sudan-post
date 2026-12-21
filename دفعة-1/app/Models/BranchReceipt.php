<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BranchReceipt extends Model
{
    use HasFactory;

    protected $fillable = ['branch_id', 'transfer_id', 'received_by', 'received_at', 'notes'];

    protected function casts(): array
    {
        return ['received_at' => 'datetime'];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(ShipmentTransfer::class, 'transfer_id');
    }
}
