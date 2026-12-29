<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLearningResourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'file' => ['required_without:external_url', 'file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,csv,odt,ods,odp,zip,jpg,jpeg,png,gif,webp'],
            'external_url' => ['nullable', 'url', 'max:2048', 'required_without:file'],
            'course_category_id' => ['nullable', 'integer', 'exists:course_categories,id'],
            'resource_category_id' => ['nullable', 'integer', 'exists:resource_categories,id'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'lesson_id' => ['nullable', 'integer', 'exists:lessons,id'],
            'resource_type' => ['nullable', Rule::in(['learning', 'general'])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ];
    }
}
