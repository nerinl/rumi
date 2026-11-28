<?php

namespace App\Http\Resources;

use App\Models\RoomieProfile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The viewer's own profile as the edit form expects it (RoomieProfileForm in
 * TypeScript). It carries the viewer's own phone, so it must only be used on
 * the viewer's own edit page. Numbers travel as strings because they fill inputs.
 *
 * @property RoomieProfile $resource
 */
class RoomieProfileFormResource extends JsonResource
{
    /**
     * @return array<string, string|bool|list<int>>
     */
    public function toArray(Request $request): array
    {
        $profile = $this->resource;

        return [
            'type' => $profile->type->value,
            'age' => (string) $profile->age,
            'gender' => $profile->gender->value,
            'occupation' => $profile->occupation->value,
            'occupation_detail' => $profile->occupation_detail ?? '',
            'phone' => $profile->phone,
            'bio' => $profile->bio ?? '',
            'budget_min' => $this->stringOrEmpty($profile->budget_min),
            'budget_max' => $this->stringOrEmpty($profile->budget_max),
            'neighborhood_ids' => $profile->preferredNeighborhoods()->pluck('neighborhoods.id')->map(fn ($id): int => (int) $id)->all(),
            'move_in_date' => $profile->move_in_date->toDateString(),
            'room_neighborhood_id' => $this->stringOrEmpty($profile->room_neighborhood_id),
            'room_rent' => $this->stringOrEmpty($profile->room_rent),
            'room_furnished' => (bool) $profile->room_furnished,
            'room_private_bathroom' => (bool) $profile->room_private_bathroom,
            'room_description' => $profile->room_description ?? '',
            'schedule' => $profile->schedule->value,
            'cleanliness' => (string) $profile->cleanliness,
            'parties' => (string) $profile->parties,
            'guests' => (string) $profile->guests,
            'works_from_home' => $profile->works_from_home,
            'has_pets' => $profile->has_pets,
            'accepts_pets' => $profile->accepts_pets,
            'smokes' => $profile->smokes,
            'accepts_smokers' => $profile->accepts_smokers,
            'roommate_gender_preference' => $profile->roommate_gender_preference->value,
        ];
    }

    private function stringOrEmpty(int|string|null $value): string
    {
        return $value === null ? '' : (string) $value;
    }
}
