<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ProfileType: string
{
    use HasOptions;

    case SeekingRoom = 'seeking_room';
    case OfferingRoom = 'offering_room';
    case SeekingPartner = 'seeking_partner';

    /**
     * Get the Spanish label shown to users.
     */
    public function label(): string
    {
        return match ($this) {
            self::SeekingRoom => 'Busco cuarto',
            self::OfferingRoom => 'Tengo cuarto',
            self::SeekingPartner => 'Busco con quién rentar',
        };
    }
}
