<?php

namespace App\Models;

use Database\Factories\NeighborhoodFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Neighborhood extends Model
{
    /** @use HasFactory<NeighborhoodFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'rent_min',
        'rent_max',
        'reference',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rent_min' => 'integer',
            'rent_max' => 'integer',
        ];
    }

    /**
     * Profiles offering a room in this neighborhood.
     *
     * @return HasMany<RoomieProfile, $this>
     */
    public function offeredRooms(): HasMany
    {
        return $this->hasMany(RoomieProfile::class, 'room_neighborhood_id');
    }

    /**
     * Seeking profiles that accept this neighborhood.
     *
     * @return BelongsToMany<RoomieProfile, $this>
     */
    public function interestedProfiles(): BelongsToMany
    {
        return $this->belongsToMany(RoomieProfile::class, 'neighborhood_roomie_profile');
    }
}
