<?php

namespace App\Http\Requests;

use App\Models\Branch;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSortingCenterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            && $this->user()?->hasPermission('branches.manage');
    }

    public function rules(): array
    {
        return [
            'branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')->where('is_active', true),
                Rule::unique('sorting_centers', 'branch_id'),
            ],
            'center_code' => [
                'required',
                'string',
                'max:40',
                'regex:/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/',
                Rule::unique('sorting_centers', 'center_code'),
            ],
            'capabilities' => ['nullable', 'array'],
            'capabilities.*' => ['string', Rule::in(['domestic_sorting', 'international_sorting', 'return_processing', 'temporary_storage'])],
            'is_active' => ['required', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('center_code'))) {
            $this->merge(['center_code' => strtoupper($this->input('center_code'))]);
        }
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->integer('branch_id') > 0) {
                $branch = Branch::query()->find($this->integer('branch_id'));
                if (! $branch || ! $branch->is_active) {
                    $validator->errors()->add('branch_id', 'اختر فرعاً نشطاً لمركز الفرز.');
                }
            }
        });
    }
}
