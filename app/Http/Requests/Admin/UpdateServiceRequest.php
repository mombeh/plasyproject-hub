<?php

namespace App\Http\Requests\Admin;

use App\Models\Service;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        $service = $this->route('service');

        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => [
                'nullable',
                'string',
                'max:200',
                Rule::unique('services', 'slug')->ignore(
                    $service instanceof Service ? $service->id : null
                ),
            ],
            'service_category_id' => ['nullable', 'integer', 'exists:service_categories,id'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:20000'],
            'cover_image' => ['nullable', 'file', 'image', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'what_offers' => ['nullable', 'string', 'max:10000'],
            'problems_addressed' => ['nullable', 'string', 'max:10000'],
            'target_audience' => ['nullable', 'string', 'max:10000'],
            'included' => ['nullable', 'string', 'max:10000'],
            'deliverables' => ['nullable', 'string', 'max:10000'],
            'requirements' => ['nullable', 'string', 'max:10000'],
            'estimated_duration' => ['nullable', 'string', 'max:100'],
            'technologies' => ['nullable', 'array', 'max:20'],
            'technologies.*' => ['required', 'string', 'max:40'],
            'starting_price' => ['nullable', 'string', 'max:100'],
            'external_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'is_featured' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
