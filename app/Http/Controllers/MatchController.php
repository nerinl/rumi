<?php

namespace App\Http\Controllers;

use App\Http\Resources\MatchResource;
use App\Models\Report;
use App\Models\RoomieProfile;
use App\Services\Compatibility\CompatibilityService;
use App\Services\ExploreFeed;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MatchController extends Controller
{
    /**
     * Mutual matches of the viewer, most compatible first. Profiles the viewer
     * reported are left out.
     */
    public function index(Request $request, CompatibilityService $compatibility): Response
    {
        // Query instead of the relation property, so the profile is not attached
        // to the user that HandleInertiaRequests shares with the page.
        $viewer = $request->user()->roomieProfile()->firstOrFail();
        $viewer->load(ExploreFeed::RELATIONS);

        $matches = RoomieProfile::query()
            ->with(ExploreFeed::RELATIONS)
            ->mutualMatchesOf($viewer)
            ->whereNotIn('id', Report::query()->select('reported_profile_id')->where('reporter_profile_id', $viewer->id))
            ->get()
            ->map(fn (RoomieProfile $match): array => (new MatchResource(
                $match,
                $viewer,
                $compatibility->evaluate($viewer, $match),
            ))->resolve($request))
            ->sortByDesc('score')
            ->values()
            ->all();

        return Inertia::render('matches/index', [
            'matches' => $matches,
        ]);
    }
}
