<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class CompleteDeliveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('shipments.operations') ?? false;
    }

    public function rules(): array
    {
        return [
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_relation' => ['nullable', 'string', 'max:100'],
            'verification_method' => ['required', 'in:recipient_name,otp,signature'],
            'proof_file' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'max:10240',
            ],
        ];
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('verification_method') === 'signature' && ! $this->hasFile('proof_file')) {
                $validator->errors()->add('proof_file', 'يتطلب إثبات التوقيع رفع صورة أو ملف PDF.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'proof_file.mimes' => 'الإثبات المقبول: PDF أو JPG أو PNG.',
            'proof_file.max' => 'الحد الأقصى للإثبات 10 ميجابايت.',
        ];
    }
}
