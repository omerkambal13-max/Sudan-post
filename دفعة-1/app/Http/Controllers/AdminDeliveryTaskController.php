<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompleteDeliveryRequest;
use App\Http\Requests\RecordDeliveryAttemptRequest;
use App\Models\DeliveryTask;
use App\Services\DeliveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDeliveryTaskController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.viewDeliveryTasks');

        $status = $request->string('status')->toString();
        $tasks = DeliveryTask::query()
            ->with(['shipment:id,tracking_number,receiver_name,receiver_phone', 'branch:id,name_ar', 'assignedTo:id,name'])
            ->when(! $request->user()->hasRole('super_admin'), function ($query) use ($request): void {
                $query->where(function ($scope) use ($request): void {
                    $scope->where('assigned_to', $request->user()->id)
                        ->orWhereIn('branch_id', $request->user()->branches()->pluck('branches.id'));
                });
            })
            ->when(in_array($status, ['assigned', 'in_progress', 'completed'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.delivery-tasks.index', compact('tasks', 'status'));
    }

    public function show(DeliveryTask $task): View
    {
        Gate::authorize('admin.viewDeliveryTasks');
        $this->ensureAccessible(request(), $task);
        $task->load(['shipment:id,tracking_number,receiver_name,receiver_phone,receiver_address,current_status', 'branch:id,name_ar', 'assignedTo:id,name', 'attempts' => fn ($query) => $query->latest('attempted_at'), 'confirmation']);

        return view('admin.delivery-tasks.show', compact('task'));
    }

    public function start(DeliveryTask $task, Request $request, DeliveryService $deliveryService): RedirectResponse
    {
        Gate::authorize('admin.manageDeliveryTasks');
        $this->ensureDriver($request, $task);
        $deliveryService->start($task, $request->user());

        return back()->with('success', 'تم بدء مهمة التوصيل.');
    }

    public function attempt(
        RecordDeliveryAttemptRequest $request,
        DeliveryTask $task,
        DeliveryService $deliveryService,
    ): RedirectResponse {
        Gate::authorize('admin.manageDeliveryTasks');
        $this->ensureDriver($request, $task);
        $deliveryService->recordAttempt($task, $request->user(), $request->validated());

        return back()->with('success', 'تم تسجيل محاولة التوصيل.');
    }

    public function resume(DeliveryTask $task, Request $request, DeliveryService $deliveryService): RedirectResponse
    {
        Gate::authorize('admin.manageDeliveryTasks');
        $this->ensureDriver($request, $task);
        $deliveryService->resumeAfterFailure($task, $request->user());

        return back()->with('success', 'تمت إعادة جدولة مهمة التوصيل.');
    }

    public function complete(
        CompleteDeliveryRequest $request,
        DeliveryTask $task,
        DeliveryService $deliveryService,
    ): RedirectResponse {
        Gate::authorize('admin.manageDeliveryTasks');
        $this->ensureDriver($request, $task);
        $proof = $request->validated();
        $proof['proof_file'] = $request->file('proof_file');
        $deliveryService->complete($task, $request->user(), $proof);

        return back()->with('success', 'تم توثيق التسليم وتحديث حالة الشحنة.');
    }

    public function downloadProof(DeliveryTask $task): StreamedResponse
    {
        Gate::authorize('admin.viewDeliveryTasks');
        $this->ensureAccessible(request(), $task);
        $confirmation = $task->confirmation()->first();
        abort_unless($confirmation && filled($confirmation->proof_file_path), 404, 'لا يوجد إثبات ملفي لهذه المهمة.');
        abort_unless(Storage::disk('local')->exists($confirmation->proof_file_path), 404, 'ملف الإثبات غير متاح.');

        $extension = pathinfo($confirmation->proof_file_path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download(
            $confirmation->proof_file_path,
            'delivery-proof-' . $task->id . '.' . $extension,
        );
    }

    private function ensureDriver(Request $request, DeliveryTask $task): void
    {
        abort_unless((int) $task->assigned_to === (int) $request->user()->id, 403, 'مهمة التوصيل غير مسندة إليك.');
    }

    private function ensureAccessible(Request $request, DeliveryTask $task): void
    {
        abort_unless(
            $request->user()->hasRole('super_admin')
            || (int) $task->assigned_to === (int) $request->user()->id
            || $request->user()->branches()->whereKey($task->branch_id)->exists(),
            403,
            'لا تملك نطاق مهمة التوصيل.',
        );
    }
}
