<?php

namespace App\Enums;

/**
 * Estado de una pregunta del debate: abierta (admite respuestas) o resuelta por el dueño.
 */
enum QuestionStatus: string
{
    case Open = 'open';
    case Resolved = 'closed';
}
