<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceTypeRequest;
use App\Http\Requests\UpdateServiceTypeRequest;
use App\Models\ServiceType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminServiceTypeController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('admin.manageServices');

        $search = trim($request->string('search')->toString());
        $serviceTypes = ServiceType::query()
            ->withCount('pricingRules')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
            }))
            ->orderBy('name_ar')
            ->paginate(15)
            ->withQueryString();

        return view('admin.service-types.index', compact('serviceTypes', 'search'));
    }

    public function create(): View
    {
        Gate::authorize('admin.manageServices');

        return view('admin.service-types.create');
    }

    public function store(StoreServiceTypeRequest $request): RedirectResponse
    {
        Gate::authorize('admin.manageServices');
        $data = $request->validated();
        $data['code'] = strtoupper($data['code']);

        ServiceType::query()->create($data);

        return redirect()
            ->route('admin.service-types.index')
            ->with('success', 'تم إنشاء نوع الخدمة.');
    }

    public function edit(ServiceType $serviceType): View
    {
        Gate::authorize('admin.manageServices');

        return view('admin.service-types.edit', compact('serviceType'));
    }

    public function update(UpdateServiceTypeRequest $request, ServiceType $serviceType): RedirectResponse
    {
        Gate::authorize('admin.manageServices');
        $serviceType->update($request->validated());

        return redirect()
            ->route('admin.service-types.index')
            ->with('success', 'تم تحديث نوع الخدمة. يمكن تعطيل الخدمة دون حذف سجلها أو قواعد تسعيرها.');
    }
}
