<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\GenderPreference;
use App\Enums\Occupation;
use App\Enums\ProfileType;
use App\Enums\Schedule;
use Database\Factories\RoomieProfileFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class RoomieProfile extends Model
{
    /** @use HasFactory<RoomieProfileFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'age',
        'gender',
        'occupation',
        'occupation_detail',
        'bio',
        'phone',
        'schedule',
        'cleanliness',
        'parties',
        'guests',
        'works_from_home',
        'has_pets',
        'accepts_pets',
        'smokes',
        'accepts_smokers',
        'roommate_gender_preference',
        'move_in_date',
        'budget_min',
        'budget_max',
        'room_neighborhood_id',
        'room_rent',
        'room_furnished',
        'room_private_bathroom',
        'room_description',
        'is_active',
    ];

    /**
     * The phone is private: it must never leave the server by accident.
     *
     * @var list<string>
     */
    protected $hidden = [
        'phone',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ProfileType::class,
            'gender' => Gender::class,
            'occupation' => Occupation::class,
            'schedule' => Schedule::class,
            'roommate_gender_preference' => GenderPreference::class,
            'age' => 'integer',
            'cleanliness' => 'integer',
            'parties' => 'integer',
            'guests' => 'integer',
            'works_from_home' => 'boolean',
            'has_pets' => 'boolean',
            'accepts_pets' => 'boolean',
            'smokes' => 'boolean',
            'accepts_smokers' => 'boolean',
            'move_in_date' => 'date',
            'budget_min' => 'integer',
            'budget_max' => 'integer',
            'room_rent' => 'integer',
            'room_furnished' => 'boolean',
            'room_private_bathroom' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The neighborhood of the offered room (only for offering_room).
     *
     * @return BelongsTo<Neighborhood, $this>
     */
    public function roomNeighborhood(): BelongsTo
    {
        return $this->belongsTo(Neighborhood::class, 'room_neighborhood_id');
    }

    /**
     * Acceptable neighborhoods for seeking profiles. Empty means any neighborhood.
     *
     * @return BelongsToMany<Neighborhood, $this>
     */
    public function preferredNeighborhoods(): BelongsToMany
    {
        return $this->belongsToMany(Neighborhood::class, 'neighborhood_roomie_profile');
    }

    /**
     * @return HasMany<Interest, $this>
     */
    public function sentInterests(): HasMany
    {
        return $this->hasMany(Interest::class, 'from_profile_id');
    }

    /**
     * @return HasMany<Interest, $this>
     */
    public function receivedInterests(): HasMany
    {
        return $this->hasMany(Interest::class, 'to_profile_id');
    }

    /**
     * First word of the user's name. The full name never leaves the server.
     */
    public function firstName(): string
    {
        return Str::before(trim($this->user->name), ' ');
    }

    /**
     * Initials of the first and last word of the name. Only the initials leave the server.
     */
    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->user->name)) ?: [];
        $first = $words[0] ?? '';
        $last = count($words) > 1 ? $words[count($words) - 1] : '';

        return Str::upper(Str::substr($first, 0, 1).Str::substr($last, 0, 1));
    }

    public function hasRoom(): bool
    {
        return $this->type === ProfileType::OfferingRoom;
    }

    /**
     * A match exists when both profiles marked interest in each other.
     */
    public function isMutualMatchWith(RoomieProfile $other): bool
    {
        return $this->sentInterests()->where('to_profile_id', $other->id)->exists()
            && $this->receivedInterests()->where('from_profile_id', $other->id)->exists();
    }

    /**
     * Active profiles with mutual interest with the given profile.
     *
     * @param  Builder<RoomieProfile>  $query
     */
    public function scopeMutualMatchesOf(Builder $query, RoomieProfile $profile): void
    {
        $query->where('is_active', true)
            ->whereIn('id', Interest::query()->select('to_profile_id')->where('from_profile_id', $profile->id))
            ->whereIn('id', Interest::query()->select('from_profile_id')->where('to_profile_id', $profile->id));
    }

    public function whatsappUrl(string $message): string
    {
        return 'https://wa.me/52'.$this->phone.'?text='.rawurlencode($message);
    }
}
