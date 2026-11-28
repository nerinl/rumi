<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Models\RoomieProfile;
use App\Services\ExploreFeed;
use Illuminate\Http\RedirectResponse;

class ReportController extends Controller
{
    /**
     * Reports a profile. The reported profile disappears from the reporter's feed.
     */
    public function store(StoreReportRequest $request, RoomieProfile $roomieProfile, ExploreFeed $feed): RedirectResponse
    {
        $viewer = $request->user()->roomieProfile()->firstOrFail();

        abort_unless($feed->canReach($viewer, $roomieProfile), 404);

        Report::firstOrCreate(
            [
                'reporter_profile_id' => $viewer->id,
                'reported_profile_id' => $roomieProfile->id,
            ],
            $request->validated(),
        );

        return to_route('explore')->with('success', 'Reporte enviado. Ya no verás este perfil.');
    }
}
