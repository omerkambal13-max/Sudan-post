<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePricingRuleRequest;
use App\Http\Requests\UpdatePricingRuleRequest;
use App\Models\PricingRule;
use App\Models\ServiceType;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminPricingRuleController extends Controller
{
    public function index(): View
    {
        Gate::authorize('admin.managePricing');

        $rules = PricingRule::query()
            ->with(['serviceType:id,name_ar', 'originState:id,name_ar', 'destinationState:id,name_ar'])
            ->latest('effective_from')
            ->paginate(15);

        return view('admin.pricing-rules.index', compact('rules'));
    }

    public function create(): View
    {
        Gate::authorize('admin.managePricing');
        [$serviceTypes, $states] = $this->formOptions();
        $pricingRule = null;

        return view('admin.pricing-rules.create', compact('serviceTypes', 'states', 'pricingRule'));
    }

    public function store(StorePricingRuleRequest $request): RedirectResponse
    {
        Gate::authorize('admin.managePricing');
        $data = $request->validated();
        $data['currency_code'] = strtoupper($data['currency_code']);

        PricingRule::query()->create($data);

        return redirect()->route('admin.pricing-rules.index')->with('success', 'تم إنشاء قاعدة التسعير.');
    }

    public function edit(PricingRule $pricingRule): View
    {
        Gate::authorize('admin.managePricing');
        [$serviceTypes, $states] = $this->formOptions();

        return view('admin.pricing-rules.edit', compact('pricingRule', 'serviceTypes', 'states'));
    }

    public function update(UpdatePricingRuleRequest $request, PricingRule $pricingRule): RedirectResponse
    {
        Gate::authorize('admin.managePricing');
        $data = $request->validated();
        $data['currency_code'] = strtoupper($data['currency_code']);

        DB::transaction(fn () => $pricingRule->update($data));

        return redirect()->route('admin.pricing-rules.index')->with('success', 'تم تحديث قاعدة التسعير.');
    }

    private function formOptions(): array
    {
        return [
            ServiceType::query()->orderBy('name_ar')->get(['id', 'name_ar', 'code']),
            State::query()->where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar']),
        ];
    }
}
