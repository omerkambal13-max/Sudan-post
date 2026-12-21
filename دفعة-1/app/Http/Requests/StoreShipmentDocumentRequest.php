<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShipmentDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_active ?? false;
    }

    public function rules(): array
    {
        return [
            'document_type' => [
                'required',
                'string',
                Rule::in(['shipping_label', 'invoice', 'customs', 'identity', 'delivery_proof', 'supporting', 'other']),
            ],
            'document' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'max:10240',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'document.required' => 'اختر ملف المستند.',
            'document.mimes' => 'أنواع المستندات المقبولة: PDF أو JPG أو PNG.',
            'document.max' => 'الحد الأقصى لحجم المستند 10 ميجابايت.',
        ];
    }
}
