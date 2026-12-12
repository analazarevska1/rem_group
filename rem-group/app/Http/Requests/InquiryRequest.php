<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:200'],
            'email'   => ['required', 'email', 'max:200'],
            'phone'   => ['nullable', 'string', 'max:60'],
            'service' => ['required', 'string', 'max:60'],
            'property'=> ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:4000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => __('site.contact.errors.name_required'),
            'email.required'   => __('site.contact.errors.email_required'),
            'email.email'      => __('site.contact.errors.email_invalid'),
            'service.required' => __('site.contact.errors.service_required'),
            'message.required' => __('site.contact.errors.message_required'),
        ];
    }
}
