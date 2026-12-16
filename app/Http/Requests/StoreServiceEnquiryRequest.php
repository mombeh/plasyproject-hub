<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'organization' => ['nullable', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'preferred_contact_method' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Ensure the referenced service is published and publicly available.
     */
    protected function prepareForValidation(): void
    {
        //
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'service_id.exists' => 'The selected service is not available.',
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $serviceId = $this->input('service_id');

            if ($serviceId && ! Service::query()->published()->whereKey($serviceId)->exists()) {
                $validator->errors()->add(
                    'service_id',
                    'The selected service is not available for enquiries.'
                );
            }
        });
    }
}
