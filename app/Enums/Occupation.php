<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum Occupation: string
{
    use HasOptions;

    case Student = 'student';
    case PlantWorker = 'plant_worker';
    case Professional = 'professional';
    case HealthWorker = 'health_worker';
    case SelfEmployed = 'self_employed';
    case Other = 'other';

    /**
     * Get the Spanish label shown to users.
     */
    public function label(): string
    {
        return match ($this) {
            self::Student => 'Estudiante',
            self::PlantWorker => 'Trabajo en planta o industria',
            self::Professional => 'Profesionista',
            self::HealthWorker => 'Trabajo en salud',
            self::SelfEmployed => 'Trabajo por mi cuenta',
            self::Other => 'Otro',
        };
    }
}
