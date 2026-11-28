<?php

namespace App\Http\Controllers;

use App\Enums\ReportReason;
use App\Http\Resources\ProfileDetailResource;
use App\Models\Interest;
use App\Models\Report;
use App\Models\RoomieProfile;
use App\Services\Compatibility\CompatibilityService;
use App\Services\ExploreFeed;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileViewController extends Controller
{
    /**
     * Detail of a profile the viewer could see in Explore. Own, inactive,
     * incompatible (hard filters) or reported profiles answer 404.
     */
    public function show(Request $request, RoomieProfile $roomieProfile, ExploreFeed $feed, CompatibilityService $compatibility): Response
    {
        // Query instead of the relation property, so the profile is not attached
        // to the user that HandleInertiaRequests shares with the page.
        $viewer = $request->user()->roomieProfile()->firstOrFail();

        abort_unless($feed->canReach($viewer, $roomieProfile), 404);

        abort_if(Report::query()
            ->where('reporter_profile_id', $viewer->id)
            ->where('reported_profile_id', $roomieProfile->id)
            ->exists(), 404);

        $alreadyInterested = Interest::query()
            ->where('from_profile_id', $viewer->id)
            ->where('to_profile_id', $roomieProfile->id)
            ->exists();

        return Inertia::render('profiles/show', [
            'profile' => (new ProfileDetailResource(
                $roomieProfile,
                $compatibility->evaluate($viewer, $roomieProfile),
                $viewer,
                $alreadyInterested,
            ))->resolve($request),
            'report_reasons' => ReportReason::options(),
        ]);
    }
}
