<?php

namespace App\Http\Requests;

use App\Models\State;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCityRequest extends FormRequest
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
            'state_id' => ['required', 'integer', Rule::exists('states', 'id')->where('is_active', true)],
            'code' => ['required', 'string', 'max:30', 'regex:/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/', Rule::unique('cities', 'code')->where('state_id', $this->input('state_id'))],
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

            $state = State::query()->find($this->integer('state_id'));
            if (! $state || ! $state->is_active) {
                $validator->errors()->add('state_id', 'اختر ولاية نشطة.');

                return;
            }

            if (! $this->boolean('is_demo') && blank($this->input('source_reference'))) {
                $validator->errors()->add('source_reference', 'مرجع المصدر مطلوب للبيانات غير التجريبية.');
            }

            if (! $this->boolean('is_demo') && ($state->is_demo || blank($state->source_reference))) {
                $validator->errors()->add('is_demo', 'لا يمكن تسجيل المدينة كغير تجريبية قبل توثيق الولاية بمصدر.');
            }
        });
    }
}
