<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHomepageSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->is_admin;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'hero_heading' => ['required', 'string', 'max:200'],
            'hero_subtitle' => ['required', 'string', 'max:1000'],
            'hero_primary_cta_text' => ['required', 'string', 'max:100'],
            'hero_primary_cta_url' => ['required', 'string', 'max:200'],
            'hero_secondary_cta_text' => ['required', 'string', 'max:100'],
            'hero_secondary_cta_url' => ['required', 'string', 'max:200'],
            'hero_image' => ['nullable', 'string', 'max:2048'],
            'about_heading' => ['required', 'string', 'max:200'],
            'about_description' => ['required', 'string', 'max:2000'],
            'about_button_text' => ['required', 'string', 'max:100'],
            'about_button_url' => ['required', 'string', 'max:200'],
            'promo_heading' => ['required', 'string', 'max:200'],
            'promo_description' => ['required', 'string', 'max:1000'],
            'promo_button_text' => ['required', 'string', 'max:100'],
            'promo_button_url' => ['required', 'string', 'max:200'],
        ];
    }
}
