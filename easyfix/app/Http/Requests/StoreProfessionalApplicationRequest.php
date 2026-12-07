<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfessionalApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', 'max:30', 'regex:/^(\+?960)?[\s-]?[3679]\d{2}[\s-]?\d{4}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'Please provide a phone number so we can contact you.',
            'phone.regex' => 'Enter a valid Maldivian phone number, for example 777 1234.',
        ];
    }
}
