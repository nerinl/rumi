<?php

use App\Enums\ReportReason;
use App\Enums\Schedule;
use App\Models\Interest;
use App\Models\Report;
use App\Models\RoomieProfile;
use App\Services\ExploreFeed;

/**
 * Seeker with a 3,000 to 5,000 budget, any neighborhood and fixed habits.
 */
function feedViewer(): RoomieProfile
{
    return RoomieProfile::factory()->seekingRoom()->create([
        ...sameHabits(),
        'budget_min' => 3000,
        'budget_max' => 5000,
    ]);
}

/**
 * A room that passes every hard filter against feedViewer().
 *
 * @param  array<string, mixed>  $attributes
 */
function feedRoom(array $attributes = []): RoomieProfile
{
    return RoomieProfile::factory()->offeringRoom()->create([...sameHabits(), 'room_rent' => 3500, ...$attributes]);
}

/**
 * @return array<string, mixed>
 */
function sameHabits(): array
{
    return [
        'schedule' => Schedule::Day,
        'cleanliness' => 3,
        'parties' => 3,
        'guests' => 3,
        'works_from_home' => false,
        'age' => 25,
        'move_in_date' => '2026-12-15',
    ];
}

/**
 * @return list<int>
 */
function feedIds(RoomieProfile $viewer): array
{
    return app(ExploreFeed::class)->for($viewer)->map(fn (array $entry): int => $entry[0]->id)->all();
}

test('profiles are ordered from the highest score to the lowest', function () {
    $viewer = feedViewer();
    $lowScore = feedRoom([
        'schedule' => Schedule::Rotating,
        'cleanliness' => 5,
        'parties' => 1,
        'guests' => 5,
        'works_from_home' => true,
        'age' => 45,
        'move_in_date' => '2027-06-01',
        'room_rent' => 5200,
    ]);
    $highScore = feedRoom();

    $feed = app(ExploreFeed::class)->for($viewer);

    expect($feed->map(fn (array $entry): array => [$entry[0]->id, $entry[1]->score])->all())
        ->toBe([[$highScore->id, 100], [$lowScore->id, 46]]);
});

test('profiles that fail the hard filters are not included', function () {
    $viewer = feedViewer();
    $visible = feedRoom();
    feedRoom(['room_rent' => 9000]);
    feedRoom(['smokes' => true, 'accepts_smokers' => true]);

    expect(feedIds($viewer))->toBe([$visible->id]);
});

test('inactive profiles are not included', function () {
    $viewer = feedViewer();
    $visible = feedRoom();
    RoomieProfile::factory()->offeringRoom()->inactive()->create([...sameHabits(), 'room_rent' => 3500]);

    expect(feedIds($viewer))->toBe([$visible->id]);
});

test('profiles the viewer already marked as interesting are not included', function () {
    $viewer = feedViewer();
    $visible = feedRoom();
    $alreadyInterested = feedRoom();
    Interest::create(['from_profile_id' => $viewer->id, 'to_profile_id' => $alreadyInterested->id]);

    expect(feedIds($viewer))->toBe([$visible->id]);
});

test('profiles that marked interest in the viewer are still included', function () {
    $viewer = feedViewer();
    $interestedInViewer = feedRoom();
    Interest::create(['from_profile_id' => $interestedInViewer->id, 'to_profile_id' => $viewer->id]);

    expect(feedIds($viewer))->toBe([$interestedInViewer->id]);
});

test('profiles the viewer reported are not included', function () {
    $viewer = feedViewer();
    $visible = feedRoom();
    $reported = feedRoom();
    Report::create([
        'reporter_profile_id' => $viewer->id,
        'reported_profile_id' => $reported->id,
        'reason' => ReportReason::Scam,
    ]);

    expect(feedIds($viewer))->toBe([$visible->id]);
});
