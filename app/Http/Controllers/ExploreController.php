<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProfileCardResource;
use App\Services\ExploreFeed;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExploreController extends Controller
{
    public function index(Request $request, ExploreFeed $feed): Response
    {
        // Query instead of the relation property, so the profile is not attached
        // to the user that HandleInertiaRequests shares with the page.
        $viewer = $request->user()->roomieProfile()->firstOrFail();

        return Inertia::render('explore/index', [
            'profiles' => $feed->for($viewer)
                ->map(fn (array $entry): array => (new ProfileCardResource($entry[0], $entry[1]))->resolve($request))
                ->all(),
        ]);
    }
}
