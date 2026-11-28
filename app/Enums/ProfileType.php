<?php

namespace App\Enums;

use App\Enums\Concerns\HasDescribedOptions;
use App\Enums\Concerns\HasOptions;

enum ProfileType: string
{
    use HasDescribedOptions;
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

    /**
     * Get the helper text shown in the first step of the profile form.
     */
    public function description(): string
    {
        return match ($this) {
            self::SeekingRoom => 'Quiero mudarme a un lugar que ya existe.',
            self::OfferingRoom => 'Tengo un cuarto libre y busco con quién compartir.',
            self::SeekingPartner => 'Quiero encontrar a alguien para rentar juntos un lugar nuevo.',
        };
    }
}
