<?php

namespace App\Http\Requests;

use App\Models\Branch;
use App\Models\City;
use App\Models\PricingRule;
use App\Models\State;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            && $this->user()?->hasPermission('branches.manage');
    }

    public function rules(): array
    {
        return [
            'name_ar' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'source_reference' => ['nullable', 'string', 'max:500'],
            'is_demo' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            /** @var State $state */
            $state = $this->route('state');
            $isDemo = $this->boolean('is_demo');
            $isActive = $this->boolean('is_active');

            if (! $isDemo && blank($this->input('source_reference'))) {
                $validator->errors()->add('source_reference', 'مرجع المصدر مطلوب للبيانات غير التجريبية.');
            }

            if ($isDemo && (
                Branch::query()->where('state_id', $state->id)->where('is_demo', false)->exists()
                || City::query()->where('state_id', $state->id)->where(fn ($query) => $query->where('is_demo', false)->orWhereNull('is_demo'))->exists()
            )) {
                $validator->errors()->add('is_demo', 'لا يمكن وسم الولاية كتجريبية ما دامت مرتبطة بمدن غير تجريبية أو غير مصنفة.');
            }

            if ($state->is_active && ! $isActive) {
                $hasActiveBranches = Branch::query()->where('state_id', $state->id)->where('is_active', true)->exists();
                $hasActiveCities = City::query()->where('state_id', $state->id)->where('is_active', true)->exists();
                $hasActivePricing = PricingRule::query()
                    ->where('is_active', true)
                    ->where(fn ($query) => $query->where('origin_state_id', $state->id)->orWhere('destination_state_id', $state->id))
                    ->exists();

                if ($hasActiveBranches || $hasActiveCities || $hasActivePricing) {
                    $validator->errors()->add('is_active', 'عطّل المدن والفروع وقواعد التسعير المرتبطة أولاً.');
                }
            }
        });
    }
}
