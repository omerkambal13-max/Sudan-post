<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSupportTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_active ?? false;
    }

    public function rules(): array
    {
        return [
            'shipment_id' => ['nullable', 'integer', 'exists:shipments,id'],
            'subject' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:50'],
            'priority' => ['nullable', 'in:low,normal,high,urgent'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }
}
