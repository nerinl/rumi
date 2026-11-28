<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum GenderPreference: string
{
    use HasOptions;

    case Any = 'any';
    case Female = 'female';
    case Male = 'male';

    /**
     * Get the Spanish label shown to users.
     */
    public function label(): string
    {
        return match ($this) {
            self::Any => 'Me da igual',
            self::Female => 'Solo mujeres',
            self::Male => 'Solo hombres',
        };
    }
}
