<?php

namespace App\Exceptions;

use DomainException;
use Illuminate\Http\JsonResponse;

/**
 * Se intenta responder a una pregunta que el dueño ya ha resuelto.
 */
class QuestionClosedException extends DomainException
{
    public function __construct()
    {
        parent::__construct('Esta pregunta ya está resuelta y no admite más respuestas.');
    }

    public function render(): JsonResponse
    {
        return response()->json(['message' => $this->getMessage(), 'error' => 'question_closed'], 422);
    }
}
