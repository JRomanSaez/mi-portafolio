<?php

namespace App\Enums;

/**
 * Quién puede ver un proyecto: solo su dueño (private) o cualquier visitante (public).
 */
enum ProjectVisibility: string
{
    case Private = 'private';
    case Public = 'public';

    /**
     * Valores aceptados, para reglas de validación.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
