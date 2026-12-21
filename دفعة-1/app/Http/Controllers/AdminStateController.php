<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStateRequest;
use App\Http\Requests\UpdateStateRequest;
use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminStateController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.manageBranches');

        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $states = State::query()
            ->withCount(['cities', 'branches'])
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
            }))
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('is_active', $status === 'active'))
            ->orderBy('name_ar')
            ->paginate(15)
            ->withQueryString();

        return view('admin.geography.states.index', compact('states', 'search', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('admin.manageBranches');

        return view('admin.geography.states.create');
    }

    public function store(StoreStateRequest $request): RedirectResponse
    {
        Gate::authorize('admin.manageBranches');
        $data = $request->validated();
        $data['code'] = strtoupper($data['code']);

        DB::transaction(function () use ($data, $request): void {
            $state = State::query()->create($data);
            ActivityLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'geography.state_created',
                'subject_type' => State::class,
                'subject_id' => $state->id,
                'new_values' => $state->only(['code', 'name_ar', 'name_en', 'source_reference', 'is_demo', 'is_active']),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()->route('admin.geography.states.index')->with('success', 'تم إنشاء الولاية وحفظ مرجع بياناتها.');
    }

    public function edit(State $state): View
    {
        Gate::authorize('admin.manageBranches');
        $state->loadCount(['cities', 'branches']);

        return view('admin.geography.states.edit', compact('state'));
    }

    public function update(UpdateStateRequest $request, State $state): RedirectResponse
    {
        Gate::authorize('admin.manageBranches');
        $data = $request->validated();

        DB::transaction(function () use ($state, $data, $request): void {
            $oldValues = $state->only(array_keys($data));
            $state->update($data);
            $changes = Arr::except($state->getChanges(), ['updated_at']);
            if ($changes === []) {
                return;
            }

            $changedFields = array_keys($changes);
            ActivityLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'geography.state_updated',
                'subject_type' => State::class,
                'subject_id' => $state->id,
                'old_values' => Arr::only($oldValues, $changedFields),
                'new_values' => Arr::only($state->getAttributes(), $changedFields),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()->route('admin.geography.states.index')->with('success', 'تم تحديث بيانات الولاية مع حفظ سجل التدقيق.');
    }
}
