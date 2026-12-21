<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStateRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $this->merge(['code' => strtoupper($this->input('code'))]);
        }
    }

    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            && $this->user()?->hasPermission('branches.manage');
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', 'regex:/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/', Rule::unique('states', 'code')],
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
            if (! $validator->errors()->isNotEmpty() && ! $this->boolean('is_demo') && blank($this->input('source_reference'))) {
                $validator->errors()->add('source_reference', 'مرجع المصدر مطلوب للبيانات غير التجريبية.');
            }
        });
    }
}
