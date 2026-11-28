<?php

namespace App\Http\Resources;

use App\Models\RoomieProfile;
use App\Services\Compatibility\CompatibilityResult;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A mutual match. The only resource that carries the phone (inside whatsapp_url),
 * so it must only be used by MatchController, which filters by mutual interest.
 *
 * @property RoomieProfile $resource
 */
class MatchResource extends JsonResource
{
    public function __construct(
        RoomieProfile $resource,
        private readonly RoomieProfile $viewer,
        private readonly CompatibilityResult $result,
    ) {
        parent::__construct($resource);
    }

    /**
     * @return array{id: int, first_name: string, initials: string, age: int, occupation: string, score: int, whatsapp_url: string}
     */
    public function toArray(Request $request): array
    {
        $profile = $this->resource;

        return [
            'id' => $profile->id,
            'first_name' => $profile->firstName(),
            'initials' => $profile->initials(),
            'age' => $profile->age,
            'occupation' => $profile->occupation_detail ?: $profile->occupation->label(),
            'score' => $this->result->score,
            'whatsapp_url' => $profile->whatsappUrl($this->message($profile)),
        ];
    }

    /**
     * Prefilled WhatsApp message from the viewer, depending on who has the room.
     */
    private function message(RoomieProfile $profile): string
    {
        $greeting = "Hola {$profile->firstName()}, hicimos match en DepaMatch ({$this->result->score}% de compatibilidad).";

        return match (true) {
            $profile->hasRoom() => "{$greeting} ¿Te late platicar sobre el cuarto en {$profile->roomNeighborhood?->name}?",
            $this->viewer->hasRoom() => "{$greeting} ¿Te gustaría platicar sobre el cuarto que tengo disponible?",
            default => "{$greeting} ¿Te late que platiquemos para rentar juntos?",
        };
    }
}
