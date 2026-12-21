<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePricingRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            && $this->user()?->hasPermission('pricing.manage');
    }

    public function rules(): array
    {
        return [
            'service_type_id' => ['required', 'integer', Rule::exists('service_types', 'id')->where('is_active', true)],
            'origin_state_id' => ['nullable', 'integer', 'exists:states,id'],
            'destination_state_id' => ['nullable', 'integer', 'exists:states,id'],
            'min_weight_kg' => ['required', 'numeric', 'min:0', 'max:9999999.999'],
            'max_weight_kg' => ['required', 'numeric', 'gt:min_weight_kg', 'max:9999999.999'],
            'base_fee' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'fee_per_extra_kg' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'currency_code' => ['required', 'string', 'size:3', 'alpha'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
