<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interest extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'from_profile_id',
        'to_profile_id',
    ];

    /**
     * @return BelongsTo<RoomieProfile, $this>
     */
    public function fromProfile(): BelongsTo
    {
        return $this->belongsTo(RoomieProfile::class, 'from_profile_id');
    }

    /**
     * @return BelongsTo<RoomieProfile, $this>
     */
    public function toProfile(): BelongsTo
    {
        return $this->belongsTo(RoomieProfile::class, 'to_profile_id');
    }
}
