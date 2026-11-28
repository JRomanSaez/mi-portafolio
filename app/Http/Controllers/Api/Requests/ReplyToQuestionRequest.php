<?php

namespace App\Http\Controllers\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Texto de una respuesta del debate.
 */
class ReplyToQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return ['body' => ['required', 'string', 'min:2', 'max:2000']];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required' => 'Escribe tu respuesta.',
            'body.min' => 'La respuesta es demasiado corta.',
            'body.max' => 'La respuesta no puede pasar de 2000 caracteres.',
        ];
    }
}
