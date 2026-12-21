<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBranchRequest;
use App\Http\Requests\UpdateBranchRequest;
use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminBranchController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.manageBranches');

        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $branches = Branch::query()
            ->with(['state:id,name_ar', 'city:id,name_ar'])
            ->withCount('users')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
            }))
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('is_active', $status === 'active'))
            ->orderBy('name_ar')
            ->paginate(15)
            ->withQueryString();

        return view('admin.branches.index', compact('branches', 'search', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('admin.manageBranches');
        $cities = $this->activeCities();

        return view('admin.branches.create', compact('cities'));
    }

    public function store(StoreBranchRequest $request): RedirectResponse
    {
        Gate::authorize('admin.manageBranches');
        $data = $request->validated();
        $city = $this->findActiveCity((int) $data['city_id']);
        $data['code'] = strtoupper($data['code']);
        $data['state_id'] = $city->state_id;
        $data['branch_type'] = 'branch';
        $data['working_hours'] = $this->normalizeWorkingHours($data['working_hours'] ?? null);

        DB::transaction(function () use ($data, $request): void {
            $branch = Branch::query()->create($data);
            ActivityLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'branch.created',
                'subject_type' => Branch::class,
                'subject_id' => $branch->id,
                'new_values' => $branch->only([
                    'code', 'name_ar', 'name_en', 'state_id', 'city_id', 'address',
                    'phone', 'working_hours', 'is_demo', 'is_active',
                ]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()
            ->route('admin.branches.index')
            ->with('success', 'تم إنشاء الفرع. راجع علامة البيانات التجريبية قبل استخدامه تشغيلياً.');
    }

    public function edit(Branch $branch): View
    {
        Gate::authorize('admin.manageBranches');
        $branch->load(['state:id,name_ar', 'city:id,name_ar']);
        $cities = $this->activeCities();
        $locationLocked = $branch->hasOperationalHistory();

        return view('admin.branches.edit', compact('branch', 'cities', 'locationLocked'));
    }

    public function update(UpdateBranchRequest $request, Branch $branch): RedirectResponse
    {
        Gate::authorize('admin.manageBranches');
        $data = $request->validated();
        $city = $this->findActiveCity((int) $data['city_id']);
        $data['state_id'] = $city->state_id;
        $data['branch_type'] = 'branch';
        $data['working_hours'] = $this->normalizeWorkingHours($data['working_hours'] ?? null);

        DB::transaction(function () use ($branch, $data, $request): void {
            $oldValues = $branch->only(array_keys($data));
            $branch->update($data);
            $changes = Arr::except($branch->getChanges(), ['updated_at']);
            if ($changes === []) {
                return;
            }

            $changedFields = array_keys($changes);
            ActivityLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'branch.updated',
                'subject_type' => Branch::class,
                'subject_id' => $branch->id,
                'old_values' => Arr::only($oldValues, $changedFields),
                'new_values' => Arr::only($branch->getAttributes(), $changedFields),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()
            ->route('admin.branches.index')
            ->with('success', 'تم تحديث بيانات الفرع مع الحفاظ على سجلاته التشغيلية.');
    }

    private function activeCities()
    {
        return City::query()
            ->where('is_active', true)
            ->whereHas('state', fn ($query) => $query->where('is_active', true))
            ->with('state:id,name_ar')
            ->orderBy('name_ar')
            ->get(['id', 'state_id', 'name_ar']);
    }

    private function findActiveCity(int $cityId): City
    {
        $city = City::query()
            ->where('is_active', true)
            ->whereHas('state', fn ($query) => $query->where('is_active', true))
            ->find($cityId);

        if (! $city) {
            throw ValidationException::withMessages([
                'city_id' => 'اختر مدينة وولاية نشطتين.',
            ]);
        }

        return $city;
    }

    private function normalizeWorkingHours(?array $workingHours): ?array
    {
        if ($workingHours === null) {
            return null;
        }

        $workingHours = array_filter($workingHours, fn ($hours) => filled($hours));

        return $workingHours === [] ? null : $workingHours;
    }
}
