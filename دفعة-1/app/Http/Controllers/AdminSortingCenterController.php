<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSortingCenterRequest;
use App\Http\Requests\UpdateSortingCenterRequest;
use App\Models\Branch;
use App\Models\SortingCenter;
use App\Services\SortingCenterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;

class AdminSortingCenterController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.manageBranches');

        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $centers = SortingCenter::query()
            ->with('branch:id,name_ar,code')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('center_code', 'like', "%{$search}%")
                    ->orWhereHas('branch', fn ($branch) => $branch->where('name_ar', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
            }))
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('is_active', $status === 'active'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.sorting-centers.index', compact('centers', 'search', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('admin.manageBranches');
        $branches = $this->availableBranches();

        return view('admin.sorting-centers.create', compact('branches'));
    }

    public function store(StoreSortingCenterRequest $request, SortingCenterService $service): RedirectResponse
    {
        Gate::authorize('admin.manageBranches');
        try {
            $service->create($request->user(), $request->validated());
        } catch (RuntimeException $exception) {
            return back()->withInput()->withErrors(['branch_id' => $exception->getMessage()]);
        }

        return redirect()->route('admin.sorting-centers.index')
            ->with('success', 'تم إنشاء مركز الفرز وحفظ سجل التدقيق.');
    }

    public function edit(SortingCenter $sortingCenter): View
    {
        Gate::authorize('admin.manageBranches');
        $sortingCenter->load('branch:id,name_ar,code');

        return view('admin.sorting-centers.edit', compact('sortingCenter'));
    }

    public function update(UpdateSortingCenterRequest $request, SortingCenter $sortingCenter, SortingCenterService $service): RedirectResponse
    {
        Gate::authorize('admin.manageBranches');
        $service->update($sortingCenter, $request->user(), $request->validated());

        return redirect()->route('admin.sorting-centers.index')
            ->with('success', 'تم تحديث مركز الفرز دون تغيير الفرع أو رمز المركز.');
    }

    private function availableBranches()
    {
        return Branch::query()
            ->where('is_active', true)
            ->whereDoesntHave('sortingCenter')
            ->orderBy('name_ar')
            ->get(['id', 'name_ar', 'code']);
    }
}
