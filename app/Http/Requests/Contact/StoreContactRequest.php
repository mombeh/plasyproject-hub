<?php

namespace App\Http\Requests\Contact;

use App\Models\ContactEnquiry;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Strip header newlines
        $this->merge([
            'name' => $this->stripNewlines('name'),
            'email' => $this->stripNewlines('email'),
            'subject' => $this->stripNewlines('subject'),
        ]);
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'category' => ['required', 'string', Rule::in(ContactEnquiry::CATEGORIES)],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'category.in' => 'Please select a valid enquiry category.',
            'message.min' => 'Your message must be at least 10 characters.',
        ];
    }

    private function stripNewlines(string $field): mixed
    {
        $value = $this->input($field);

        return is_string($value) ? str_replace(["\r", "\n"], ' ', $value) : $value;
    }
}
