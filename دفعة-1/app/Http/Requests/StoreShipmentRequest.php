<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use App\Models\ServiceType;

class StoreShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('shipments.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'service_type_id' => ['required', 'integer', Rule::exists('service_types', 'id')->where('is_active', true)],
            'sender_name' => ['required', 'string', 'max:160'],
            'sender_phone' => ['required', 'string', 'max:30'],
            'sender_email' => ['nullable', 'email', 'max:255'],
            'sender_address' => ['required', 'string', 'max:255'],
            'receiver_name' => ['required', 'string', 'max:160'],
            'receiver_phone' => ['required', 'string', 'max:30'],
            'receiver_email' => ['nullable', 'email', 'max:255'],
            'receiver_address' => ['required', 'string', 'max:255'],
            'contents_description' => ['required', 'string', 'max:5000'],
            'content_category' => ['nullable', 'string', 'max:80'],
            'declared_weight' => ['required', 'numeric', 'gt:0'],
            'pieces_count' => ['required', 'integer', 'min:1'],
            'dimensions' => ['nullable', 'array'],
        ];
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $serviceType = ServiceType::query()->find($this->integer('service_type_id'));
            if (! $serviceType) {
                return;
            }

            $weight = (float) $this->input('declared_weight');
            if (
                $weight < (float) $serviceType->min_weight_kg
                || ($serviceType->max_weight_kg !== null && $weight > (float) $serviceType->max_weight_kg)
            ) {
                $validator->errors()->add('declared_weight', 'الوزن خارج الحدود المسموح بها لنوع الخدمة.');
            }
        });
    }
}
