<?php

namespace App\Http\Requests;

use App\Models\Branch;
use App\Models\City;
use App\Models\State;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            && $this->user()?->hasPermission('branches.manage');
    }

    public function rules(): array
    {
        return [
            'state_id' => ['required', 'integer', Rule::exists('states', 'id')->where('is_active', true)],
            'code' => ['sometimes', 'prohibited'],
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

            /** @var City $city */
            $city = $this->route('city');
            $state = State::query()->find($this->integer('state_id'));
            if (! $state || ! $state->is_active) {
                $validator->errors()->add('state_id', 'اختر ولاية نشطة.');

                return;
            }

            $isDemo = $this->boolean('is_demo');
            $isActive = $this->boolean('is_active');
            if (! $isDemo && blank($this->input('source_reference'))) {
                $validator->errors()->add('source_reference', 'مرجع المصدر مطلوب للبيانات غير التجريبية.');
            }
            if (! $isDemo && ($state->is_demo || blank($state->source_reference))) {
                $validator->errors()->add('is_demo', 'لا يمكن تسجيل المدينة كغير تجريبية قبل توثيق الولاية بمصدر.');
            }
            if ($isDemo && Branch::query()->where('city_id', $city->id)->where('is_demo', false)->exists()) {
                $validator->errors()->add('is_demo', 'لا يمكن وسم المدينة كتجريبية ما دامت مرتبطة بفروع تشغيلية.');
            }
            if ((int) $state->id !== (int) $city->state_id && $city->branches()->exists()) {
                $validator->errors()->add('state_id', 'لا يمكن نقل المدينة بعد ارتباطها بفروع؛ أنشئ مدينة جديدة للحفاظ على التاريخ.');
            }
            if ((int) $state->id !== (int) $city->state_id && City::query()->where('state_id', $state->id)->where('code', $city->code)->exists()) {
                $validator->errors()->add('state_id', 'يوجد رمز مدينة مطابق في الولاية المختارة.');
            }
            if ($city->is_active && ! $isActive && $city->branches()->where('is_active', true)->exists()) {
                $validator->errors()->add('is_active', 'عطّل الفروع المرتبطة بالمدينة أولاً.');
            }
        });
    }
}
