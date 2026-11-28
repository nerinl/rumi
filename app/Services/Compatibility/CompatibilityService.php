<?php

namespace App\Services\Compatibility;

use App\Enums\Gender;
use App\Enums\GenderPreference;
use App\Enums\ProfileType;
use App\Enums\Schedule;
use App\Models\RoomieProfile;
use Carbon\CarbonInterface;

/**
 * Source of truth: docs/04-COMPATIBILIDAD.md.
 */
final class CompatibilityService
{
    public const WEIGHTS = [
        'schedule' => 20,
        'cleanliness' => 20,
        'budget' => 15,
        'parties' => 15,
        'guests' => 10,
        'move_in' => 10,
        'home_office' => 5,
        'age' => 5,
    ];

    public const LABELS = [
        'schedule' => 'Horario',
        'cleanliness' => 'Orden y limpieza',
        'budget' => 'Presupuesto',
        'parties' => 'Reuniones en casa',
        'guests' => 'Visitas',
        'move_in' => 'Fecha de mudanza',
        'home_office' => 'Trabajo desde casa',
        'age' => 'Edad',
    ];

    /**
     * A room may cost up to this percentage of the seeker's maximum budget.
     */
    private const RENT_TOLERANCE_PERCENT = 110;

    public function __construct(private readonly MatchExplainer $explainer) {}

    /**
     * Mandatory filters. When they fail, the profiles never see each other.
     */
    public function passesHardFilters(RoomieProfile $a, RoomieProfile $b): bool
    {
        return $a->id !== $b->id
            && $a->is_active
            && $b->is_active
            && $this->typesAreCompatible($a->type, $b->type)
            && $this->budgetsFit($a, $b)
            && $this->neighborhoodsFit($a, $b)
            && $this->petsFit($a, $b)
            && $this->smokingFits($a, $b)
            && $this->genderPreferenceAllows($a->roommate_gender_preference, $b->gender)
            && $this->genderPreferenceAllows($b->roommate_gender_preference, $a->gender);
    }

    /**
     * $viewer defines the perspective of the sentences; the score does not change.
     */
    public function evaluate(RoomieProfile $viewer, RoomieProfile $other): CompatibilityResult
    {
        $factors = [
            'schedule' => $this->scheduleFactor($viewer->schedule, $other->schedule),
            'cleanliness' => $this->scaleFactor($viewer->cleanliness, $other->cleanliness),
            'budget' => $this->budgetFactor($viewer, $other),
            'parties' => $this->scaleFactor($viewer->parties, $other->parties),
            'guests' => $this->scaleFactor($viewer->guests, $other->guests),
            'move_in' => $this->moveInFactor($viewer->move_in_date, $other->move_in_date),
            'home_office' => $this->homeOfficeFactor($viewer->works_from_home, $other->works_from_home),
            'age' => $this->ageFactor($viewer->age, $other->age),
        ];

        $criteria = [];

        foreach (self::WEIGHTS as $key => $weight) {
            $kind = $this->kindFor($factors[$key]);

            $criteria[] = new CriterionResult(
                key: $key,
                label: self::LABELS[$key],
                weight: $weight,
                factor: $factors[$key],
                kind: $kind,
                sentence: $this->explainer->sentence($key, $kind, $viewer, $other),
                highlight: $this->explainer->highlight($key, $viewer, $other),
            );
        }

        $points = array_sum(array_map(fn (CriterionResult $criterion): float => $criterion->points(), $criteria));
        $score = (int) round($points);

        return new CompatibilityResult($score, $this->labelFor($score), $criteria);
    }

    public function labelFor(int $score): string
    {
        return match (true) {
            $score >= 85 => 'Muy compatibles',
            $score >= 70 => 'Compatibles',
            $score >= 50 => 'Podría funcionar',
            default => 'Poco compatibles',
        };
    }

    private function typesAreCompatible(ProfileType $a, ProfileType $b): bool
    {
        return match ($a) {
            ProfileType::SeekingRoom => $b === ProfileType::OfferingRoom,
            ProfileType::OfferingRoom => $b !== ProfileType::OfferingRoom,
            ProfileType::SeekingPartner => $b !== ProfileType::SeekingRoom,
        };
    }

    private function budgetsFit(RoomieProfile $a, RoomieProfile $b): bool
    {
        $roomPair = $this->roomPair($a, $b);

        if ($roomPair !== null) {
            [$owner, $seeker] = $roomPair;

            return $this->rentIsWithinTolerance((int) $owner->room_rent, (int) $seeker->budget_max);
        }

        return $a->budget_min <= $b->budget_max && $b->budget_min <= $a->budget_max;
    }

    /**
     * An empty list of preferred neighborhoods means "any neighborhood".
     */
    private function neighborhoodsFit(RoomieProfile $a, RoomieProfile $b): bool
    {
        $roomPair = $this->roomPair($a, $b);

        if ($roomPair !== null) {
            [$owner, $seeker] = $roomPair;
            $preferred = $this->preferredNeighborhoodIds($seeker);

            return $preferred === [] || in_array((int) $owner->room_neighborhood_id, $preferred, true);
        }

        $preferredByA = $this->preferredNeighborhoodIds($a);
        $preferredByB = $this->preferredNeighborhoodIds($b);

        return $preferredByA === []
            || $preferredByB === []
            || array_intersect($preferredByA, $preferredByB) !== [];
    }

    private function petsFit(RoomieProfile $a, RoomieProfile $b): bool
    {
        return ! ($a->has_pets && ! $b->accepts_pets)
            && ! ($b->has_pets && ! $a->accepts_pets);
    }

    private function smokingFits(RoomieProfile $a, RoomieProfile $b): bool
    {
        return ! ($a->smokes && ! $b->accepts_smokers)
            && ! ($b->smokes && ! $a->accepts_smokers);
    }

    private function genderPreferenceAllows(GenderPreference $preference, Gender $gender): bool
    {
        return match ($preference) {
            GenderPreference::Any => true,
            GenderPreference::Female => $gender === Gender::Female,
            GenderPreference::Male => $gender === Gender::Male,
        };
    }

    private function scheduleFactor(Schedule $a, Schedule $b): float
    {
        if ($a === $b) {
            return match ($a) {
                Schedule::Day, Schedule::Night => 1.0,
                Schedule::Mixed => 0.8,
                Schedule::Rotating => 0.7,
            };
        }

        $pair = [$a, $b];

        if (in_array(Schedule::Day, $pair, true) && in_array(Schedule::Night, $pair, true)) {
            return 0.9;
        }

        if (in_array(Schedule::Mixed, $pair, true)) {
            return 0.7;
        }

        return 0.6;
    }

    /**
     * For the 1 to 5 scales (cleanliness, parties, guests).
     */
    private function scaleFactor(int $a, int $b): float
    {
        return 1 - abs($a - $b) / 4;
    }

    private function budgetFactor(RoomieProfile $a, RoomieProfile $b): float
    {
        $roomPair = $this->roomPair($a, $b);

        if ($roomPair !== null) {
            [$owner, $seeker] = $roomPair;

            return $this->roomRentFactor((int) $owner->room_rent, (int) $seeker->budget_min, (int) $seeker->budget_max);
        }

        return $this->budgetOverlapFactor(
            (int) $a->budget_min,
            (int) $a->budget_max,
            (int) $b->budget_min,
            (int) $b->budget_max,
        );
    }

    /**
     * Compares with integers (rent * 2 against min + max) to avoid float rounding at the edges.
     */
    private function roomRentFactor(int $rent, int $budgetMin, int $budgetMax): float
    {
        if ($rent * 2 <= $budgetMin + $budgetMax) {
            return 1.0;
        }

        if ($rent <= $budgetMax) {
            return 0.8;
        }

        if ($this->rentIsWithinTolerance($rent, $budgetMax)) {
            return 0.4;
        }

        return 0.0;
    }

    /**
     * Rounded to 4 decimals so results like 0.7000000000000001 do not leak
     * into the strength and difference thresholds.
     */
    private function budgetOverlapFactor(int $minA, int $maxA, int $minB, int $maxB): float
    {
        $overlap = min($maxA, $maxB) - max($minA, $minB);
        $narrowestWidth = min($maxA - $minA, $maxB - $minB);
        $ratio = $narrowestWidth === 0 ? 1 : max(0, min(1, $overlap / $narrowestWidth));

        return round(0.4 + 0.6 * $ratio, 4);
    }

    private function moveInFactor(CarbonInterface $a, CarbonInterface $b): float
    {
        $days = (int) round(abs($a->diffInDays($b)));

        return match (true) {
            $days <= 15 => 1.0,
            $days <= 30 => 0.7,
            $days <= 60 => 0.4,
            default => 0.1,
        };
    }

    private function homeOfficeFactor(bool $a, bool $b): float
    {
        return $a === $b ? 1.0 : 0.6;
    }

    private function ageFactor(int $a, int $b): float
    {
        $years = abs($a - $b);

        return match (true) {
            $years <= 3 => 1.0,
            $years <= 7 => 0.7,
            $years <= 12 => 0.4,
            default => 0.2,
        };
    }

    private function kindFor(float $factor): string
    {
        return match (true) {
            $factor >= 0.85 => CriterionResult::STRENGTH,
            $factor <= 0.5 => CriterionResult::DIFFERENCE,
            default => CriterionResult::NEUTRAL,
        };
    }

    /**
     * Uses integer math because budget_max * 1.10 is not exact in floating point.
     */
    private function rentIsWithinTolerance(int $rent, int $budgetMax): bool
    {
        return $rent * 100 <= $budgetMax * self::RENT_TOLERANCE_PERCENT;
    }

    /**
     * When one of the profiles offers a room, returns [owner, seeker].
     *
     * @return array{0: RoomieProfile, 1: RoomieProfile}|null
     */
    private function roomPair(RoomieProfile $a, RoomieProfile $b): ?array
    {
        return match (true) {
            $a->hasRoom() => [$a, $b],
            $b->hasRoom() => [$b, $a],
            default => null,
        };
    }

    /**
     * @return list<int>
     */
    private function preferredNeighborhoodIds(RoomieProfile $profile): array
    {
        return array_map(intval(...), $profile->preferredNeighborhoods->modelKeys());
    }
}
