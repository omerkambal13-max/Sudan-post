<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\ActivityLog;
use App\Models\DeliveryAttempt;
use App\Models\DeliveryConfirmation;
use App\Models\DeliveryTask;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DeliveryService
{
    public function assign(Shipment $shipment, User $assignedTo, User $assignedBy, array $data = []): DeliveryTask
    {
        return DB::transaction(function () use ($shipment, $assignedTo, $assignedBy, $data): DeliveryTask {
            $shipment->refresh();

            if ($shipment->current_status !== ShipmentStatus::ReadyForDelivery) {
                throw new RuntimeException('الشحنة ليست جاهزة للتوصيل.');
            }

            $existing = DeliveryTask::query()
                ->where('shipment_id', $shipment->id)
                ->whereIn('status', ['assigned', 'in_progress'])
                ->exists();
            if ($existing) {
                throw new RuntimeException('للشحنة مهمة توصيل نشطة بالفعل.');
            }

            $task = DeliveryTask::create([
                'shipment_id' => $shipment->id,
                'branch_id' => $shipment->current_branch_id ?? $shipment->destination_branch_id,
                'assigned_to' => $assignedTo->id,
                'assigned_by' => $assignedBy->id,
                'status' => 'assigned',
                'scheduled_at' => $data['scheduled_at'] ?? null,
                'cod_amount' => $data['cod_amount'] ?? 0,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->log($assignedBy, 'delivery.assigned', $task);

            return $task;
        });
    }

    public function start(DeliveryTask $task, User $driver): DeliveryTask
    {
        $this->ensureAssignedDriver($task, $driver);

        return DB::transaction(function () use ($task, $driver): DeliveryTask {
            $task->refresh();
            if ($task->status !== 'assigned') {
                throw new RuntimeException('لا يمكن بدء مهمة في حالتها الحالية.');
            }

            $task->update(['status' => 'in_progress', 'started_at' => now()]);
            app(TrackingService::class)->transition(
                $task->shipment,
                ShipmentStatus::OutForDelivery,
                $driver,
                ['branch_id' => $task->branch_id, 'event_description' => 'بدء مهمة التوصيل'],
            );

            return $task->fresh();
        });
    }

    public function recordAttempt(DeliveryTask $task, User $driver, array $data): DeliveryAttempt
    {
        $this->ensureAssignedDriver($task, $driver);

        return DB::transaction(function () use ($task, $driver, $data): DeliveryAttempt {
            $task->refresh();
            if (! in_array($task->status, ['in_progress', 'assigned'], true)) {
                throw new RuntimeException('لا يمكن تسجيل محاولة لمهمة مغلقة.');
            }

            $attempt = $task->attempts()->create([
                'attempt_number' => ((int) $task->attempts()->max('attempt_number')) + 1,
                'outcome' => $data['outcome'],
                'failure_reason' => $data['failure_reason'] ?? null,
                'notes' => $data['notes'] ?? null,
                'attempted_at' => $data['attempted_at'] ?? now(),
                'recorded_by' => $driver->id,
            ]);

            if ($data['outcome'] === 'failed') {
                app(TrackingService::class)->transition(
                    $task->shipment,
                    ShipmentStatus::DeliveryFailed,
                    $driver,
                    ['branch_id' => $task->branch_id, 'event_description' => 'تعذر التسليم'],
                );
            }

            return $attempt;
        });
    }

    public function resumeAfterFailure(DeliveryTask $task, User $driver): DeliveryTask
    {
        $this->ensureAssignedDriver($task, $driver);

        return DB::transaction(function () use ($task, $driver): DeliveryTask {
            $task->refresh();
            if ($task->status !== 'in_progress' || $task->shipment->current_status !== ShipmentStatus::DeliveryFailed) {
                throw new RuntimeException('لا يمكن إعادة مهمة لا تحتوي على محاولة تسليم فاشلة.');
            }

            app(TrackingService::class)->transition(
                $task->shipment,
                ShipmentStatus::OutForDelivery,
                $driver,
                ['branch_id' => $task->branch_id, 'event_description' => 'إعادة جدولة مهمة التوصيل'],
            );

            return $task->fresh();
        });
    }

    public function complete(DeliveryTask $task, User $driver, array $proof): DeliveryConfirmation
    {
        $this->ensureAssignedDriver($task, $driver);

        $proofPath = null;
        if (isset($proof['proof_file']) && $proof['proof_file'] instanceof UploadedFile) {
            $file = $proof['proof_file'];
            $extension = strtolower($file->extension() ?: 'bin');
            $proofPath = $file->storeAs(
                "delivery-confirmations/{$task->id}",
                Str::uuid() . '.' . $extension,
                'local',
            );
            if (! $proofPath) {
                throw new RuntimeException('تعذر حفظ إثبات التسليم.');
            }
        }

        try {
            return DB::transaction(function () use ($task, $driver, $proof, $proofPath): DeliveryConfirmation {
            $task->refresh();
            if ($task->status !== 'in_progress') {
                throw new RuntimeException('يجب بدء مهمة التوصيل قبل إتمامها.');
            }
            if (empty($proof['recipient_name']) || empty($proof['verification_method'])) {
                throw new RuntimeException('إثبات التسليم واسم المستلم مطلوبان.');
            }

            $confirmation = DeliveryConfirmation::create([
                'delivery_task_id' => $task->id,
                'recipient_name' => $proof['recipient_name'],
                'recipient_relation' => $proof['recipient_relation'] ?? null,
                'verification_method' => $proof['verification_method'],
                'otp_verified_at' => $proof['verification_method'] === 'otp' ? now() : null,
                'proof_file_path' => $proofPath,
                'delivered_at' => now(),
                'confirmed_by' => $driver->id,
            ]);

            $task->update(['status' => 'completed', 'completed_at' => now()]);
            app(TrackingService::class)->transition(
                $task->shipment,
                ShipmentStatus::Delivered,
                $driver,
                ['branch_id' => $task->branch_id, 'event_description' => 'تم توثيق التسليم'],
            );

            return $confirmation;
            });
        } catch (\Throwable $exception) {
            if ($proofPath) {
                Storage::disk('local')->delete($proofPath);
            }

            throw $exception;
        }
    }

    private function ensureAssignedDriver(DeliveryTask $task, User $driver): void
    {
        if ((int) $task->assigned_to !== (int) $driver->id) {
            throw new RuntimeException('مهمة التوصيل غير مسندة إلى هذا الموظف.');
        }
    }

    private function log(User $actor, string $action, DeliveryTask $task): void
    {
        ActivityLog::create([
            'user_id' => $actor->id,
            'action' => $action,
            'subject_type' => DeliveryTask::class,
            'subject_id' => $task->id,
        ]);
    }
}
