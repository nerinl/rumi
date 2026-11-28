<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ReportReason: string
{
    use HasOptions;

    case FakeProfile = 'fake_profile';
    case Scam = 'scam';
    case Inappropriate = 'inappropriate';
    case Other = 'other';

    /**
     * Get the Spanish label shown to users.
     */
    public function label(): string
    {
        return match ($this) {
            self::FakeProfile => 'Parece un perfil falso',
            self::Scam => 'Posible fraude',
            self::Inappropriate => 'Contenido inapropiado',
            self::Other => 'Otro motivo',
        };
    }
}
