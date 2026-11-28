<?php

namespace App\Http\Controllers\Api\Requests;

use App\Enums\ProjectVisibility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateProjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'slug' => ['required', 'string', 'max:52', 'unique:projects,slug'],
            'status' => ['required', Rule::in(['planned', 'building', 'done'])],
            'visibility' => ['required', Rule::in(ProjectVisibility::values())],

            'version' => ['nullable', 'string', 'max:50'],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],

            'project_image' => ['nullable', 'string'],
            'contributors' => ['nullable', 'array'],

            // si los usas:
            'features' => ['nullable', 'array'],
            'milestones' => ['nullable', 'array'],
            'demos' => ['nullable', 'array'],
            'update_logs' => ['nullable', 'array'],
            'open_questions' => ['nullable', 'array'],
            'sections' => ['nullable', 'array'],

            'infra' => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            // Mensaje humano para el caso que te está pasando
            'slug.unique' => 'Este slug ya está en uso.',
            'slug.required' => 'El slug es obligatorio.',
            'slug.max' => 'El slug no puede superar 52 caracteres.',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
