<?php

namespace App\Http\Requests;

use App\Models\City;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            && $this->user()?->hasPermission('branches.manage');
    }

    public function rules(): array
    {
        return [
            'name_ar' => ['required', 'string', 'max:160'],
            'name_en' => ['nullable', 'string', 'max:160'],
            'city_id' => ['required', 'integer', Rule::exists('cities', 'id')->where('is_active', true)],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'working_hours' => ['nullable', 'array:sun,mon,tue,wed,thu,fri,sat'],
            ...$this->workingHoursRules(),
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

            $branch = $this->route('branch');
            $city = City::query()->with('state')->find($this->integer('city_id'));
            if (! $city || ! $city->is_active || ! $city->state?->is_active) {
                $validator->errors()->add('city_id', 'اختر مدينة وولاية نشطتين.');

                return;
            }

            if (! $this->boolean('is_demo') && (
                $city->is_demo !== false
                || $city->state->is_demo
                || blank($city->source_reference)
                || blank($city->state->source_reference)
            )) {
                $validator->errors()->add('is_demo', 'لا يمكن تسجيل الفرع كتشغيلي قبل توثيق المدينة والولاية بمراجع مصادر.');
            }

            if ((int) $city->id !== (int) $branch->city_id && $branch->hasOperationalHistory()) {
                $validator->errors()->add('city_id', 'لا يمكن نقل موقع فرع مرتبط بسجلات تشغيلية؛ أنشئ فرعاً جديداً وعطّل القديم للحفاظ على التاريخ.');
            }
        });
    }

    private function workingHoursRules(): array
    {
        $rules = [];
        foreach (['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'] as $day) {
            $rules["working_hours.{$day}"] = ['nullable', 'string', 'max:100'];
        }

        return $rules;
    }
}
