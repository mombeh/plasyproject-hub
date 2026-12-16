<?php

namespace App\Http\Requests\Admin;

use App\Models\CourseCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('course_categories', 'slug')->ignore(
                    $category instanceof CourseCategory ? $category->id : null
                ),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'topics' => ['nullable', 'array', 'max:20'],
            'topics.*' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ];
    }
}
