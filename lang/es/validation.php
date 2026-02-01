<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mensajes de validación por defecto
    |--------------------------------------------------------------------------
    */

    'accepted' => 'Debes aceptar este campo.',
    'accepted_if' => 'Debes aceptar este campo cuando :other sea :value.',
    'active_url' => 'No es una URL válida.',
    'after' => 'Debe ser una fecha posterior a :date.',
    'after_or_equal' => 'Debe ser una fecha posterior o igual a :date.',
    'alpha' => 'Solo puede contener letras.',
    'alpha_dash' => 'Solo puede contener letras, números, guiones y guiones bajos.',
    'alpha_num' => 'Solo puede contener letras y números.',
    'array' => 'Debe ser una lista.',
    'before' => 'Debe ser una fecha anterior a :date.',
    'before_or_equal' => 'Debe ser una fecha anterior o igual a :date.',
    'between' => [
        'numeric' => 'Debe estar entre :min y :max.',
        'file' => 'Debe pesar entre :min y :max KB.',
        'string' => 'Debe tener entre :min y :max caracteres.',
        'array' => 'Debe tener entre :min y :max elementos.',
    ],
    'boolean' => 'Debe ser verdadero o falso.',
    'confirmed' => 'La confirmación no coincide.',
    'current_password' => 'La contraseña actual no es correcta.',
    'date' => 'No es una fecha válida.',
    'date_equals' => 'Debe ser una fecha igual a :date.',
    'date_format' => 'El formato de fecha no es válido.',
    'decimal' => 'Debe tener :decimal decimales.',
    'declined' => 'Este campo debe rechazarse.',
    'different' => 'Debe ser diferente de :other.',
    'digits' => 'Debe tener :digits dígitos.',
    'digits_between' => 'Debe tener entre :min y :max dígitos.',
    'email' => 'Introduce un correo electrónico válido.',
    'ends_with' => 'Debe terminar en: :values.',
    'enum' => 'El valor seleccionado no es válido.',
    'exists' => 'El valor seleccionado no existe.',
    'file' => 'Debe ser un archivo.',
    'filled' => 'Este campo es obligatorio.',
    'gt' => [
        'numeric' => 'Debe ser mayor que :value.',
        'file' => 'Debe pesar más de :value KB.',
        'string' => 'Debe tener más de :value caracteres.',
        'array' => 'Debe tener más de :value elementos.',
    ],
    'gte' => [
        'numeric' => 'Debe ser mayor o igual que :value.',
        'file' => 'Debe pesar al menos :value KB.',
        'string' => 'Debe tener al menos :value caracteres.',
        'array' => 'Debe tener al menos :value elementos.',
    ],
    'image' => 'Debe ser una imagen.',
    'in' => 'El valor seleccionado no es válido.',
    'in_array' => 'El valor no existe en :other.',
    'integer' => 'Debe ser un número entero.',
    'ip' => 'Debe ser una dirección IP válida.',
    'json' => 'Debe ser un JSON válido.',
    'lowercase' => 'Debe estar en minúsculas.',
    'lt' => [
        'numeric' => 'Debe ser menor que :value.',
        'file' => 'Debe pesar menos de :value KB.',
        'string' => 'Debe tener menos de :value caracteres.',
        'array' => 'Debe tener menos de :value elementos.',
    ],
    'lte' => [
        'numeric' => 'Debe ser menor o igual que :value.',
        'file' => 'Debe pesar como máximo :value KB.',
        'string' => 'Debe tener como máximo :value caracteres.',
        'array' => 'Debe tener como máximo :value elementos.',
    ],
    'mac_address' => 'Debe ser una dirección MAC válida.',
    'max' => [
        'numeric' => 'No puede ser mayor que :max.',
        'file' => 'No puede pesar más de :max KB.',
        'string' => 'No puede tener más de :max caracteres.',
        'array' => 'No puede tener más de :max elementos.',
    ],
    'min' => [
        'numeric' => 'Debe ser al menos :min.',
        'file' => 'Debe pesar al menos :min KB.',
        'string' => 'Debe tener al menos :min caracteres.',
        'array' => 'Debe tener al menos :min elementos.',
    ],
    'multiple_of' => 'Debe ser múltiplo de :value.',
    'not_in' => 'El valor seleccionado no es válido.',
    'not_regex' => 'El formato no es válido.',
    'numeric' => 'Debe ser un número.',
    'password' => [
        'letters' => 'Debe contener al menos una letra.',
        'mixed' => 'Debe contener mayúsculas y minúsculas.',
        'numbers' => 'Debe contener al menos un número.',
        'symbols' => 'Debe contener al menos un símbolo.',
        'uncompromised' => 'Esta contraseña no es segura.',
    ],
    'present' => 'Este campo debe estar presente.',
    'regex' => 'El formato no es válido.',
    'required' => 'Este campo es obligatorio.',
    'required_if' => 'Este campo es obligatorio.',
    'required_unless' => 'Este campo es obligatorio.',
    'required_with' => 'Este campo es obligatorio.',
    'required_without' => 'Este campo es obligatorio.',
    'same' => 'Debe coincidir con :other.',
    'size' => [
        'numeric' => 'Debe ser :size.',
        'file' => 'Debe pesar :size KB.',
        'string' => 'Debe tener :size caracteres.',
        'array' => 'Debe contener :size elementos.',
    ],
    'string' => 'Debe ser texto.',
    'timezone' => 'Debe ser una zona horaria válida.',
    'unique' => 'Este valor ya está en uso.',
    'uploaded' => 'No se pudo subir el archivo.',
    'url' => 'Debe ser una URL válida.',
    'uuid' => 'Debe ser un UUID válido.',

    /*
    |--------------------------------------------------------------------------
    | Nombres amigables de atributos
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'email' => 'correo electrónico',
        'password' => 'contraseña',
        'password_confirmation' => 'confirmación de contraseña',
        'name' => 'nombre',
        'terms' => 'términos y condiciones',
    ],

];
