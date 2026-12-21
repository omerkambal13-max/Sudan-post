<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSortingCenterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            && $this->user()?->hasPermission('branches.manage');
    }

    public function rules(): array
    {
        return [
            'branch_id' => ['sometimes', 'prohibited'],
            'center_code' => ['sometimes', 'prohibited'],
            'capabilities' => ['nullable', 'array'],
            'capabilities.*' => ['string', Rule::in(['domestic_sorting', 'international_sorting', 'return_processing', 'temporary_storage'])],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
