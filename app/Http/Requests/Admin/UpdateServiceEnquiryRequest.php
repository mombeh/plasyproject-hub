<?php

namespace App\Http\Requests\Admin;

use App\Models\ServiceEnquiry;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        $enquiry = $this->route('serviceEnquiry');

        return [
            'status' => ['required', Rule::in(ServiceEnquiry::STATUSES)],
        ];
    }
}
