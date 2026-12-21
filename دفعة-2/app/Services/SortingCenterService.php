<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\SortingCenter;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SortingCenterService
{
    public function create(User $actor, array $data): SortingCenter
    {
        return DB::transaction(function () use ($actor, $data): SortingCenter {
            $branch = Branch::query()->whereKey($data['branch_id'])->lockForUpdate()->first();
            if (! $branch || ! $branch->is_active) {
                throw new RuntimeException('لا يمكن ربط مركز فرز بفرع غير نشط.');
            }
            if ($branch->sortingCenter()->exists()) {
                throw new RuntimeException('للفرع مركز فرز بالفعل.');
            }

            $center = SortingCenter::query()->create([
                'branch_id' => $branch->id,
                'center_code' => $data['center_code'],
                'capabilities' => $this->normalizeCapabilities($data['capabilities'] ?? null),
                'is_active' => (bool) $data['is_active'],
            ]);

            ActivityLog::query()->create([
                'user_id' => $actor->id,
                'action' => 'sorting_center.created',
                'subject_type' => SortingCenter::class,
                'subject_id' => $center->id,
                'new_values' => $center->only(['branch_id', 'center_code', 'capabilities', 'is_active']),
            ]);

            return $center;
        });
    }

    public function update(SortingCenter $center, User $actor, array $data): SortingCenter
    {
        return DB::transaction(function () use ($center, $actor, $data): SortingCenter {
            $oldValues = $center->only(['capabilities', 'is_active']);
            $center->update([
                'capabilities' => $this->normalizeCapabilities($data['capabilities'] ?? null),
                'is_active' => (bool) $data['is_active'],
            ]);

            $changes = $center->getChanges();
            unset($changes['updated_at']);
            if ($changes !== []) {
                ActivityLog::query()->create([
                    'user_id' => $actor->id,
                    'action' => 'sorting_center.updated',
                    'subject_type' => SortingCenter::class,
                    'subject_id' => $center->id,
                    'old_values' => $oldValues,
                    'new_values' => $center->only(['branch_id', 'center_code', 'capabilities', 'is_active']),
                ]);
            }

            return $center->fresh();
        });
    }

    private function normalizeCapabilities(?array $capabilities): ?array
    {
        if (! $capabilities) {
            return null;
        }

        return array_values(array_unique($capabilities));
    }
}
