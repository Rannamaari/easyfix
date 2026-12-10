<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'specific_issue' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:3', 'max:2000'],
            'address_mode' => ['required', 'in:saved,new'],
            'address_id' => ['required_if:address_mode,saved', 'nullable', 'exists:user_addresses,id'],
            'new_address_label' => ['required_if:address_mode,new', 'in:home,work,other'],
            'new_address_custom_label' => ['nullable', 'string', 'max:50'],
            'new_address' => ['required_if:address_mode,new', 'string', 'max:500'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'preferred_time_slot' => ['nullable', 'string', 'max:10'],
            'preferred_time' => ['nullable', 'date', 'after:now'],
            'urgent_service' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'captions' => ['nullable', 'array', 'max:5'],
            'captions.*' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'service_category_id.required' => 'Please choose a service.',
            'description.required' => 'Please tell us what the problem is.',
            'description.min' => 'Please add a few more words about the problem.',
            'address_id.required_if' => 'Please choose an address.',
            'new_address.required_if' => 'Please enter the address for the visit.',
            'photos.max' => 'You can upload a maximum of 5 photos.',
            'photos.*.max' => 'Each photo must be under 10MB.',
            'urgent_service.boolean' => 'Please choose whether you need urgent support.',
        ];
    }
}
