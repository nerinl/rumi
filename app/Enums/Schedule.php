<?php

namespace App\Enums;

use App\Enums\Concerns\HasDescribedOptions;
use App\Enums\Concerns\HasOptions;

enum Schedule: string
{
    use HasDescribedOptions;
    use HasOptions;

    case Day = 'day';
    case Night = 'night';
    case Rotating = 'rotating';
    case Mixed = 'mixed';

    /**
     * Get the Spanish label shown to users.
     */
    public function label(): string
    {
        return match ($this) {
            self::Day => 'De día',
            self::Night => 'De noche',
            self::Rotating => 'Turnos rotativos',
            self::Mixed => 'Variable',
        };
    }

    /**
     * Get the helper text shown in the profile form.
     */
    public function description(): string
    {
        return match ($this) {
            self::Day => 'Salgo en la mañana y regreso en la tarde o noche.',
            self::Night => 'Trabajo o estudio de noche y duermo de día.',
            self::Rotating => 'Mi horario cambia por semanas o por rol.',
            self::Mixed => 'No tengo un horario fijo.',
        };
    }
}
