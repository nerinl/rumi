<?php

namespace App\Http\Controllers;

use App\Models\Interest;
use App\Models\RoomieProfile;
use App\Services\ExploreFeed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InterestController extends Controller
{
    /**
     * "Me interesa". When the other profile already marked interest back, it is a
     * match and the viewer lands on Matches with the new match dialog open.
     */
    public function store(Request $request, RoomieProfile $roomieProfile, ExploreFeed $feed): RedirectResponse
    {
        $viewer = $request->user()->roomieProfile()->firstOrFail();

        abort_unless($feed->canReach($viewer, $roomieProfile), 404);

        Interest::firstOrCreate([
            'from_profile_id' => $viewer->id,
            'to_profile_id' => $roomieProfile->id,
        ]);

        $isMatch = Interest::query()
            ->where('from_profile_id', $roomieProfile->id)
            ->where('to_profile_id', $viewer->id)
            ->exists();

        if ($isMatch) {
            return to_route('matches.index')->with('new_match_id', $roomieProfile->id);
        }

        return to_route('explore')->with(
            'success',
            "Listo. Si {$roomieProfile->firstName()} también marca que le interesas, aparecerá en tus matches.",
        );
    }
}
