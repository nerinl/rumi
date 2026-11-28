<?php

namespace App\Http\Resources;

use App\Models\Neighborhood;
use App\Models\RoomieProfile;
use App\Services\Compatibility\CompatibilityResult;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * Explore card of another profile. Fields are listed one by one on purpose:
 * no phone, email, user_id, full name or internal dates ever leave the server.
 *
 * @property RoomieProfile $resource
 */
class ProfileCardResource extends JsonResource
{
    public function __construct(RoomieProfile $resource, protected CompatibilityResult $result)
    {
        parent::__construct($resource);
    }

    /**
     * @return array{id: int, first_name: string, initials: string, age: int, type: array{value: string, label: string}, occupation: string, neighborhoods: list<string>, money_label: string, score: int, score_label: string, highlights: list<string>}
     */
    public function toArray(Request $request): array
    {
        $profile = $this->resource;

        return [
            'id' => $profile->id,
            'first_name' => $profile->firstName(),
            'initials' => $this->initials($profile->user->name),
            'age' => $profile->age,
            'type' => ['value' => $profile->type->value, 'label' => $profile->type->label()],
            'occupation' => $profile->occupation_detail ?: $profile->occupation->label(),
            'neighborhoods' => $this->neighborhoods($profile),
            'money_label' => $profile->hasRoom()
                ? 'Renta: '.self::money($profile->room_rent)
                : 'Presupuesto: '.self::money($profile->budget_min).' a '.self::money($profile->budget_max),
            'score' => $this->result->score,
            'score_label' => $this->result->label,
            'highlights' => $this->result->highlights(),
        ];
    }

    /**
     * "$4,200" style amount in Mexican pesos, without cents.
     */
    protected static function money(int $amount): string
    {
        return '$'.number_format($amount);
    }

    /**
     * "1 de diciembre", adding the year only when it is not the current one.
     */
    protected static function longDate(CarbonInterface $date): string
    {
        $format = $date->year === now()->year ? 'j \d\e F' : 'j \d\e F \d\e Y';

        return $date->copy()->locale('es')->translatedFormat($format);
    }

    /**
     * Initials of the first and last word of the name. Only the initials leave the server.
     */
    private function initials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name)) ?: [];
        $first = $words[0] ?? '';
        $last = count($words) > 1 ? $words[count($words) - 1] : '';

        return Str::upper(Str::substr($first, 0, 1).Str::substr($last, 0, 1));
    }

    /**
     * The room neighborhood, or the preferred ones of a seeker. Empty means any neighborhood.
     *
     * @return list<string>
     */
    private function neighborhoods(RoomieProfile $profile): array
    {
        if ($profile->hasRoom()) {
            return array_values(array_filter([$profile->roomNeighborhood?->name]));
        }

        return $profile->preferredNeighborhoods
            ->sortBy('name')
            ->map(fn (Neighborhood $neighborhood): string => $neighborhood->name)
            ->values()
            ->all();
    }
}
