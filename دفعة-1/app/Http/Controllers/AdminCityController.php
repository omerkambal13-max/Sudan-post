<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCityRequest;
use App\Http\Requests\UpdateCityRequest;
use App\Models\ActivityLog;
use App\Models\City;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminCityController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.manageBranches');

        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $stateId = $request->integer('state_id');
        $cities = City::query()
            ->with('state:id,name_ar')
            ->withCount('branches')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
            }))
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('is_active', $status === 'active'))
            ->when($stateId > 0, fn ($query) => $query->where('state_id', $stateId))
            ->orderBy('name_ar')
            ->paginate(15)
            ->withQueryString();
        $states = State::query()->orderBy('name_ar')->get(['id', 'name_ar']);

        return view('admin.geography.cities.index', compact('cities', 'states', 'search', 'status', 'stateId'));
    }

    public function create(): View
    {
        Gate::authorize('admin.manageBranches');
        $states = $this->activeStates();

        return view('admin.geography.cities.create', compact('states'));
    }

    public function store(StoreCityRequest $request): RedirectResponse
    {
        Gate::authorize('admin.manageBranches');
        $data = $request->validated();
        $data['code'] = strtoupper($data['code']);

        DB::transaction(function () use ($data, $request): void {
            $city = City::query()->create($data);
            ActivityLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'geography.city_created',
                'subject_type' => City::class,
                'subject_id' => $city->id,
                'new_values' => $city->only(['state_id', 'code', 'name_ar', 'name_en', 'source_reference', 'is_demo', 'is_active']),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()->route('admin.geography.cities.index')->with('success', 'تم إنشاء المدينة وحفظ مرجع بياناتها.');
    }

    public function edit(City $city): View
    {
        Gate::authorize('admin.manageBranches');
        $city->load('state:id,name_ar')->loadCount('branches');
        $states = $this->activeStates();
        $stateLocked = $city->branches()->exists();

        return view('admin.geography.cities.edit', compact('city', 'states', 'stateLocked'));
    }

    public function update(UpdateCityRequest $request, City $city): RedirectResponse
    {
        Gate::authorize('admin.manageBranches');
        $data = $request->validated();

        DB::transaction(function () use ($city, $data, $request): void {
            $oldValues = $city->only(array_keys($data));
            $city->update($data);
            $changes = Arr::except($city->getChanges(), ['updated_at']);
            if ($changes === []) {
                return;
            }

            $changedFields = array_keys($changes);
            ActivityLog::query()->create([
                'user_id' => $request->user()->id,
                'action' => 'geography.city_updated',
                'subject_type' => City::class,
                'subject_id' => $city->id,
                'old_values' => Arr::only($oldValues, $changedFields),
                'new_values' => Arr::only($city->getAttributes(), $changedFields),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()->route('admin.geography.cities.index')->with('success', 'تم تحديث بيانات المدينة مع حفظ سجل التدقيق.');
    }

    private function activeStates()
    {
        return State::query()->where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar']);
    }
}
