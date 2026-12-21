<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AcceptShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('shipments.review') ?? false;
    }

    public function rules(): array
    {
        return [
            'origin_branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->where('is_active', true), Rule::in($this->allowedBranchIds())],
            'destination_branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->where('is_active', true), 'different:origin_branch_id', Rule::in($this->allowedBranchIds())],
        ];
    }

    private function allowedBranchIds(): array
    {
        if ($this->user()?->hasRole('super_admin')) {
            return \App\Models\Branch::query()->pluck('id')->all();
        }

        return $this->user()?->branches()->pluck('branches.id')->all() ?? [];
    }
}
