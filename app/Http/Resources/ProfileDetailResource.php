<?php

namespace App\Http\Resources;

use App\Models\RoomieProfile;
use App\Services\Compatibility\CompatibilityResult;
use App\Services\Compatibility\CriterionResult;
use Illuminate\Http\Request;

/**
 * Detail page of another profile. Extends the card with the score breakdown and
 * the side-by-side comparison. The viewer's own values are allowed here
 * (docs/09-DECISIONES.md, section 7); the other person's phone and email are not.
 *
 * @property RoomieProfile $resource
 */
class ProfileDetailResource extends ProfileCardResource
{
    /**
     * Scales shown as a 5-point track, with the texts of the questionnaire ends.
     */
    private const SCALES = [
        'cleanliness' => ['Orden', 'Me da igual el desorden', 'Necesito todo en su lugar'],
        'parties' => ['Reuniones en casa', 'Nunca hago reuniones', 'Hago reuniones seguido'],
        'guests' => ['Visitas', 'Casi nunca recibo visitas', 'Recibo visitas muy seguido'],
    ];

    public function __construct(
        RoomieProfile $resource,
        CompatibilityResult $result,
        private readonly RoomieProfile $viewer,
        private readonly bool $alreadyInterested,
    ) {
        parent::__construct($resource, $result);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $profile = $this->resource;

        return [
            ...parent::toArray($request),
            'bio' => $profile->bio,
            'schedule' => $profile->schedule->label(),
            'lifestyle' => [
                ['label' => 'Prefiere vivir con', 'value' => $profile->roommate_gender_preference->label()],
                ['label' => 'Acepta mascotas', 'value' => self::yesNo($profile->accepts_pets)],
                ['label' => 'Acepta a alguien que fuma', 'value' => self::yesNo($profile->accepts_smokers)],
            ],
            'room' => $profile->hasRoom() ? [
                'neighborhood' => (string) $profile->roomNeighborhood?->name,
                'rent_label' => self::money($profile->room_rent).' al mes',
                'furnished' => (bool) $profile->room_furnished,
                'private_bathroom' => (bool) $profile->room_private_bathroom,
                'description' => $profile->room_description,
            ] : null,
            'move_in_label' => ($profile->hasRoom() ? 'Disponible desde el ' : 'Quiere mudarse el ')
                .self::longDate($profile->move_in_date),
            'breakdown' => array_map(fn (CriterionResult $criterion): array => [
                'key' => $criterion->key,
                'label' => $criterion->label,
                'weight' => $criterion->weight,
                'factor' => $criterion->factor,
                'points' => $criterion->points(),
                'kind' => $criterion->kind,
                'sentence' => $criterion->sentence,
                'highlight' => $criterion->highlight,
            ], $this->result->criteria),
            'explanation' => $this->result->explanation(),
            'already_interested' => $this->alreadyInterested,
            'comparison' => $this->comparison($profile),
        ];
    }

    /**
     * @return array{scales: list<array{key: string, label: string, min_label: string, max_label: string, viewer: int, other: int}>, facts: list<array{key: string, label: string, viewer: string, other: string}>}
     */
    private function comparison(RoomieProfile $profile): array
    {
        $scales = [];

        foreach (self::SCALES as $key => [$label, $minLabel, $maxLabel]) {
            $scales[] = [
                'key' => $key,
                'label' => $label,
                'min_label' => $minLabel,
                'max_label' => $maxLabel,
                'viewer' => $this->viewer->{$key},
                'other' => $profile->{$key},
            ];
        }

        $facts = [
            ['schedule', 'Horario', fn (RoomieProfile $p): string => $p->schedule->label()],
            ['home_office', 'Trabajo desde casa', fn (RoomieProfile $p): string => self::yesNo($p->works_from_home)],
            ['pets', 'Mascotas', fn (RoomieProfile $p): string => $p->has_pets ? 'Tiene mascota' : 'Sin mascota'],
            ['smoking', 'Tabaco', fn (RoomieProfile $p): string => $p->smokes ? 'Fuma' : 'No fuma'],
        ];

        return [
            'scales' => $scales,
            'facts' => array_map(fn (array $fact): array => [
                'key' => $fact[0],
                'label' => $fact[1],
                'viewer' => $fact[2]($this->viewer),
                'other' => $fact[2]($profile),
            ], $facts),
        ];
    }

    private static function yesNo(?bool $value): string
    {
        return $value ? 'Sí' : 'No';
    }
}
