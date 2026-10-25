<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Derive the slug from the title when it is left empty.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->filled('slug') ? (string) $this->input('slug') : (string) $this->input('title')),
            'is_offered' => $this->boolean('is_offered'),
            'sort_order' => $this->input('sort_order', 0) ?? 0,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('courses')->ignore($this->route('course'))],
            'starts_on' => ['nullable', 'date'],
            'whatsapp_number' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s-]{8,}$/'],
            'is_offered' => ['boolean'],
            'sort_order' => ['integer', 'between:0,65535'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'syllabus' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'whatsapp_number.regex' => 'Enter the WhatsApp number in international format, e.g. +20 109 087 3748.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'starts_on' => 'start date',
            'whatsapp_number' => 'WhatsApp number',
        ];
    }
}
