<?php

namespace App\Services\Compatibility;

use App\Enums\Schedule;
use App\Models\RoomieProfile;

/**
 * Builds the template sentences of each criterion from the viewer's point of view.
 * The sentences avoid gendered adjectives so they never need agreement.
 */
final class MatchExplainer
{
    /**
     * Sentences that only depend on the kind. {name} is the other profile's first
     * name and {comparison} is "más" or "menos".
     */
    private const SENTENCES = [
        'cleanliness' => [
            CriterionResult::STRENGTH => 'Le dan la misma importancia al orden.',
            CriterionResult::NEUTRAL => 'Le dan una importancia parecida al orden.',
            CriterionResult::DIFFERENCE => '{name} le da {comparison} importancia al orden que tú.',
        ],
        'parties' => [
            CriterionResult::STRENGTH => 'Piensan igual sobre las reuniones en casa.',
            CriterionResult::NEUTRAL => 'Tienen una idea parecida sobre las reuniones en casa.',
            CriterionResult::DIFFERENCE => '{name} hace reuniones en casa {comparison} seguido que tú.',
        ],
        'guests' => [
            CriterionResult::STRENGTH => 'Reciben visitas con la misma frecuencia.',
            CriterionResult::NEUTRAL => 'Reciben visitas con una frecuencia parecida.',
            CriterionResult::DIFFERENCE => '{name} recibe visitas {comparison} seguido que tú.',
        ],
        'move_in' => [
            CriterionResult::STRENGTH => 'Sus fechas de mudanza coinciden.',
            CriterionResult::NEUTRAL => 'Sus fechas de mudanza están a unas semanas de distancia.',
            CriterionResult::DIFFERENCE => 'Sus fechas de mudanza están separadas por más de un mes.',
        ],
        'age' => [
            CriterionResult::STRENGTH => 'Tienen edades cercanas.',
            CriterionResult::NEUTRAL => 'Hay algunos años de diferencia entre ustedes.',
            CriterionResult::DIFFERENCE => 'Hay una diferencia de edad grande.',
        ],
    ];

    private const BUDGET_SENTENCES = [
        'viewer_seeks_room' => [
            CriterionResult::STRENGTH => 'La renta queda dentro de tu presupuesto.',
            CriterionResult::NEUTRAL => 'La renta está en la parte alta de tu presupuesto.',
            CriterionResult::DIFFERENCE => 'La renta está un poco arriba de tu presupuesto.',
        ],
        'viewer_has_room' => [
            CriterionResult::STRENGTH => 'Tu renta queda dentro del presupuesto de {name}.',
            CriterionResult::NEUTRAL => 'Tu renta está en la parte alta del presupuesto de {name}.',
            CriterionResult::DIFFERENCE => 'Tu renta está un poco arriba del presupuesto de {name}.',
        ],
        'no_room' => [
            CriterionResult::STRENGTH => 'Sus presupuestos coinciden.',
            CriterionResult::NEUTRAL => 'Sus presupuestos coinciden en parte.',
            CriterionResult::DIFFERENCE => 'Sus presupuestos apenas se cruzan.',
        ],
    ];

    private const HIGHLIGHTS = [
        'schedule' => 'Horarios compatibles',
        'cleanliness' => 'Mismo nivel de orden',
        'budget' => 'Dentro del presupuesto',
        'parties' => 'Igual con las reuniones',
        'guests' => 'Igual con las visitas',
        'move_in' => 'Fechas de mudanza cercanas',
        'home_office' => 'Mismo esquema de trabajo',
        'age' => 'Edades cercanas',
    ];

    public function sentence(string $key, string $kind, RoomieProfile $viewer, RoomieProfile $other): string
    {
        $template = match ($key) {
            'schedule' => $this->scheduleSentence($kind, $viewer->schedule, $other->schedule),
            'budget' => self::BUDGET_SENTENCES[$this->budgetPerspective($viewer, $other)][$kind],
            'home_office' => $this->homeOfficeSentence($viewer->works_from_home, $other->works_from_home),
            default => self::SENTENCES[$key][$kind],
        };

        $comparison = in_array($key, ['cleanliness', 'parties', 'guests'], true) && $other->{$key} > $viewer->{$key}
            ? 'más'
            : 'menos';

        return strtr($template, [
            '{name}' => $other->firstName(),
            '{comparison}' => $comparison,
        ]);
    }

    public function highlight(string $key, RoomieProfile $viewer, RoomieProfile $other): string
    {
        if ($key === 'budget' && $this->budgetPerspective($viewer, $other) === 'no_room') {
            return 'Presupuestos parecidos';
        }

        return self::HIGHLIGHTS[$key];
    }

    /**
     * The schedule factor never goes below 0.6, so there is no difference sentence.
     */
    private function scheduleSentence(string $kind, Schedule $viewer, Schedule $other): string
    {
        if ($kind !== CriterionResult::STRENGTH) {
            return 'Sus horarios no siempre coinciden; conviene platicarlo.';
        }

        if ($viewer === $other) {
            $time = $viewer === Schedule::Night ? 'de noche' : 'de día';

            return "Los dos tienen horario {$time}.";
        }

        return 'Sus horarios se complementan: casi no coinciden en casa.';
    }

    private function homeOfficeSentence(bool $viewerWorksFromHome, bool $otherWorksFromHome): string
    {
        return match (true) {
            $viewerWorksFromHome && $otherWorksFromHome => 'Los dos trabajan desde casa.',
            ! $viewerWorksFromHome && ! $otherWorksFromHome => 'Ninguno de los dos trabaja desde casa.',
            $otherWorksFromHome => '{name} trabaja desde casa y tú no.',
            default => 'Tú trabajas desde casa y {name} no.',
        };
    }

    private function budgetPerspective(RoomieProfile $viewer, RoomieProfile $other): string
    {
        return match (true) {
            $other->hasRoom() => 'viewer_seeks_room',
            $viewer->hasRoom() => 'viewer_has_room',
            default => 'no_room',
        };
    }
}
