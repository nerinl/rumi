<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum Gender: string
{
    use HasOptions;

    case Female = 'female';
    case Male = 'male';
    case NonBinary = 'non_binary';

    /**
     * Get the Spanish label shown to users.
     */
    public function label(): string
    {
        return match ($this) {
            self::Female => 'Mujer',
            self::Male => 'Hombre',
            self::NonBinary => 'No binario',
        };
    }
}
