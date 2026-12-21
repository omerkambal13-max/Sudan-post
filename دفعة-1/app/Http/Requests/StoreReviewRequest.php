<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_active ?? false;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'اختر تقييماً من نجمة إلى خمس نجوم.',
            'rating.between' => 'يجب أن يكون التقييم بين 1 و5 نجوم.',
            'comment.max' => 'لا يتجاوز التعليق 2000 محرف.',
        ];
    }
}
