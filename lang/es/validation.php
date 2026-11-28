<?php

/*
| Mensajes de validación en español de México. Solo incluye las reglas que usa
| la app; las demás caen al inglés (APP_FALLBACK_LOCALE).
| TODO(post-hackaton): completar con el resto de reglas.
*/

return [

    'after_or_equal' => 'Elige una fecha de hoy en adelante.',
    'array' => 'El campo :attribute no es válido.',
    'between' => [
        'numeric' => 'El campo :attribute debe estar entre :min y :max.',
    ],
    'boolean' => 'El campo :attribute debe ser sí o no.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'date' => 'Escribe una fecha válida en :attribute.',
    'email' => 'Escribe un correo válido.',
    'enum' => 'Elige una opción de :attribute.',
    'exists' => 'Elige una opción válida de :attribute.',
    'gte' => [
        'numeric' => 'El campo :attribute debe ser mayor o igual que :value.',
    ],
    'integer' => 'El campo :attribute debe ser un número entero.',
    'lowercase' => 'El campo :attribute debe estar en minúsculas.',
    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'min' => [
        'numeric' => 'El campo :attribute debe ser de al menos :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'regex' => 'El formato de :attribute no es válido.',
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'unique' => 'Ese :attribute ya está registrado.',

    'custom' => [
        'type' => [
            'required' => 'Elige qué buscas.',
        ],
        'phone' => [
            'regex' => 'Escribe tu WhatsApp a 10 dígitos, sin lada de país.',
        ],
        'budget_max' => [
            'gte' => 'El presupuesto "Hasta" debe ser mayor o igual que "Desde".',
        ],
    ],

    'attributes' => [
        'type' => 'qué buscas',
        'age' => 'edad',
        'gender' => 'género',
        'occupation' => 'ocupación',
        'occupation_detail' => 'cuéntanos un poco más',
        'bio' => 'sobre ti',
        'phone' => 'WhatsApp',
        'schedule' => 'horario',
        'cleanliness' => 'orden',
        'parties' => 'reuniones en casa',
        'guests' => 'visitas',
        'works_from_home' => 'trabajo o estudio desde casa',
        'has_pets' => 'tengo mascota',
        'accepts_pets' => 'acepto vivir con mascotas',
        'smokes' => 'fumo',
        'accepts_smokers' => 'acepto vivir con alguien que fuma',
        'roommate_gender_preference' => 'prefiero vivir con',
        'move_in_date' => 'fecha',
        'budget_min' => 'desde',
        'budget_max' => 'hasta',
        'neighborhood_ids' => 'colonias',
        'neighborhood_ids.*' => 'colonia',
        'room_neighborhood_id' => 'colonia del cuarto',
        'room_rent' => 'renta mensual del cuarto',
        'room_furnished' => 'está amueblado',
        'room_private_bathroom' => 'tiene baño propio',
        'room_description' => 'descripción del cuarto',
        'reason' => 'motivo',
        'details' => 'detalles',
        'name' => 'nombre',
        'email' => 'correo',
        'password' => 'contraseña',
    ],

];
