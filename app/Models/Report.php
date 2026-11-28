<?php

namespace App\Models;

use App\Enums\ReportReason;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'reporter_profile_id',
        'reported_profile_id',
        'reason',
        'details',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reason' => ReportReason::class,
        ];
    }

    /**
     * @return BelongsTo<RoomieProfile, $this>
     */
    public function reporterProfile(): BelongsTo
    {
        return $this->belongsTo(RoomieProfile::class, 'reporter_profile_id');
    }

    /**
     * @return BelongsTo<RoomieProfile, $this>
     */
    public function reportedProfile(): BelongsTo
    {
        return $this->belongsTo(RoomieProfile::class, 'reported_profile_id');
    }
}
