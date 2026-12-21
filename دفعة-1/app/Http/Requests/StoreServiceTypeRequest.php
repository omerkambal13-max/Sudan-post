<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            && $this->user()?->hasPermission('services.manage');
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:40', 'regex:/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/', Rule::unique('service_types', 'code')],
            'name_ar' => ['required', 'string', 'max:160'],
            'name_en' => ['nullable', 'string', 'max:160'],
            'shipping_scope' => ['required', Rule::in(['domestic'])],
            'min_weight_kg' => ['required', 'numeric', 'min:0', 'max:9999999.999'],
            'max_weight_kg' => ['nullable', 'numeric', 'gt:min_weight_kg', 'max:9999999.999'],
            'estimated_days' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
