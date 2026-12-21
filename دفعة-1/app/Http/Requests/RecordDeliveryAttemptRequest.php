<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecordDeliveryAttemptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('shipments.operations') ?? false;
    }

    public function rules(): array
    {
        return [
            'outcome' => ['required', 'in:successful,failed'],
            'failure_reason' => ['nullable', 'string', 'max:255', 'required_if:outcome,failed'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'attempted_at' => ['nullable', 'date'],
        ];
    }
}
