<?php

namespace App\Services;

use App\Models\Interest;
use App\Models\Report;
use App\Models\RoomieProfile;
use App\Services\Compatibility\CompatibilityResult;
use App\Services\Compatibility\CompatibilityService;
use Illuminate\Support\Collection;

/**
 * Builds the Explore feed of a profile. See docs/02-ARQUITECTURA.md ("Explorar: cómo se calcula el feed").
 *
 * TODO(post-hackaton): precalcular puntajes o paginar cuando haya miles de perfiles.
 */
class ExploreFeed
{
    /**
     * Relations the hard filters, the score and the resources read.
     */
    public const RELATIONS = ['user', 'roomNeighborhood', 'preferredNeighborhoods'];

    public function __construct(private readonly CompatibilityService $compatibility) {}

    /**
     * Whether the viewer may open, mark interest in or report the other profile.
     * Own, inactive and incompatible (hard filters) profiles are out of reach,
     * so nobody can act by URL on someone who would never appear in the feed.
     */
    public function canReach(RoomieProfile $viewer, RoomieProfile $other): bool
    {
        $viewer->loadMissing(self::RELATIONS);
        $other->loadMissing(self::RELATIONS);

        return $this->compatibility->passesHardFilters($viewer, $other);
    }

    /**
     * Visible profiles for the viewer, ordered by score (highest first, ties by id).
     *
     * @return Collection<int, array{0: RoomieProfile, 1: CompatibilityResult}>
     */
    public function for(RoomieProfile $viewer): Collection
    {
        $viewer->loadMissing(self::RELATIONS);

        return RoomieProfile::query()
            ->with(self::RELATIONS)
            ->where('is_active', true)
            ->whereKeyNot($viewer->getKey())
            ->whereNotIn('id', Interest::query()->select('to_profile_id')->where('from_profile_id', $viewer->getKey()))
            ->whereNotIn('id', Report::query()->select('reported_profile_id')->where('reporter_profile_id', $viewer->getKey()))
            ->get()
            ->filter(fn (RoomieProfile $candidate): bool => $this->compatibility->passesHardFilters($viewer, $candidate))
            ->map(fn (RoomieProfile $candidate): array => [$candidate, $this->compatibility->evaluate($viewer, $candidate)])
            ->sort(fn (array $a, array $b): int => [$b[1]->score, $a[0]->id] <=> [$a[1]->score, $b[0]->id])
            ->values();
    }
}
