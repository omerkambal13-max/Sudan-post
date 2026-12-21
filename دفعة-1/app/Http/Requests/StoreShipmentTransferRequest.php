<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShipmentTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('shipments.operations') ?? false;
    }

    public function rules(): array
    {
        return [
            'origin_branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->where('is_active', true)],
            'destination_branch_id' => ['required', 'integer', 'different:origin_branch_id', Rule::exists('branches', 'id')->where('is_active', true)],
            'transport_mode' => ['nullable', 'string', 'max:60'],
            'vehicle_reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
