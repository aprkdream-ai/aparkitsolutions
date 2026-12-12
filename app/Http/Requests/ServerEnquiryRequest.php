<?php

namespace App\Http\Requests;

use App\Support\Content;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/** Same protections as the contact form, with the server enquiry's fields. */
class ServerEnquiryRequest extends ContactRequest
{
    protected array $cleaned = [
        'name', 'email', 'phone', 'company', 'provider', 'environment', 'system', 'technology',
        'service', 'problem', 'urgency', 'details',
    ];

    public function rules(): array
    {
        $options = config('site.contact.server');

        return Arr::only(parent::rules(), ['name', 'email', 'phone', 'company', 'consent', 'captcha']) + [
            'service' => ['required', 'string', Rule::in(Content::services()->where('form', 'server')->keys()->push('other')->all())],
            'provider' => ['nullable', 'string', Rule::in($options['providers'])],
            'environment' => ['nullable', 'string', Rule::in($options['environments'])],
            'system' => ['nullable', 'string', Rule::in($options['systems'])],
            'technology' => ['nullable', 'string', 'max:200'],
            'problem' => ['required', 'string', 'min:20', 'max:3000'],
            'urgency' => ['required', 'string', Rule::in($options['urgency'])],
            'details' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'service.required' => 'Please choose the service you need.',
            'urgency.required' => 'Please tell us how urgent this is.',
            'problem.required' => 'Please describe the current problem or goal.',
            'problem.min' => 'Please tell us a little more (at least 20 characters).',
        ];
    }
}
