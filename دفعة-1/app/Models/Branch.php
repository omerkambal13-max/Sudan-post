<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'state_id', 'city_id', 'code', 'name_ar', 'name_en', 'branch_type',
        'address', 'phone', 'working_hours', 'is_demo', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'working_hours' => 'array',
            'is_demo' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function sortingCenter(): HasOne
    {
        return $this->hasOne(SortingCenter::class);
    }

    public function hasOperationalHistory(): bool
    {
        $branchId = $this->getKey();

        return DB::table('shipment_requests')
            ->where('origin_branch_id', $branchId)
            ->orWhere('destination_branch_id', $branchId)
            ->exists()
            || DB::table('shipments')
                ->where('origin_branch_id', $branchId)
                ->orWhere('destination_branch_id', $branchId)
                ->orWhere('current_branch_id', $branchId)
                ->exists()
            || DB::table('shipment_transfers')
                ->where('origin_branch_id', $branchId)
                ->orWhere('destination_branch_id', $branchId)
                ->exists()
            || DB::table('shipment_tracking_events')->where('branch_id', $branchId)->exists()
            || DB::table('delivery_tasks')->where('branch_id', $branchId)->exists()
            || DB::table('sorting_centers')->where('branch_id', $branchId)->exists()
            || DB::table('branch_receipts')->where('branch_id', $branchId)->exists()
            || DB::table('payments')->where('branch_id', $branchId)->exists();
    }
}
