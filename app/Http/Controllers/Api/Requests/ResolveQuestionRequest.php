<?php

namespace App\Http\Controllers\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Resolver una pregunta, opcionalmente señalando la respuesta que la resuelve.
 */
class ResolveQuestionRequest extends FormRequest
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
        return ['reply_id' => ['nullable', 'integer']];
    }
}
