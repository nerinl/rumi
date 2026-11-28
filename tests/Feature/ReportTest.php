<?php

use App\Enums\ReportReason;
use App\Models\Report;
use App\Models\RoomieProfile;

/**
 * Seeker with a 3,000 to 5,000 budget who accepts any neighborhood.
 */
function reportViewer(): RoomieProfile
{
    return RoomieProfile::factory()->seekingRoom()->create(['budget_min' => 3000, 'budget_max' => 5000]);
}

/**
 * A room that passes every hard filter against reportViewer().
 *
 * @param  array<string, mixed>  $attributes
 */
function reportRoom(array $attributes = []): RoomieProfile
{
    return RoomieProfile::factory()->offeringRoom()->create(['room_rent' => 3500, ...$attributes]);
}

test('reporting hides the profile from the feed and its detail answers 404', function () {
    $viewer = reportViewer();
    $room = reportRoom();

    $this->actingAs($viewer->user)
        ->get('/explorar')
        ->assertInertia(fn ($page) => $page->where('profiles.0.id', $room->id));

    $this->actingAs($viewer->user)
        ->post("/perfiles/{$room->id}/reportar", ['reason' => 'scam', 'details' => 'Pide depósito antes de verlo.'])
        ->assertRedirect('/explorar')
        ->assertSessionHas('success', 'Reporte enviado. Ya no verás este perfil.');

    $report = Report::query()->sole();
    expect($report->reporter_profile_id)->toBe($viewer->id)
        ->and($report->reported_profile_id)->toBe($room->id)
        ->and($report->reason)->toBe(ReportReason::Scam)
        ->and($report->details)->toBe('Pide depósito antes de verlo.');

    $this->actingAs($viewer->user)
        ->get('/explorar')
        ->assertInertia(fn ($page) => $page->has('profiles', 0));

    $this->actingAs($viewer->user)
        ->get("/perfiles/{$room->id}")
        ->assertNotFound();
});

test('reporting twice does not duplicate the report', function () {
    $viewer = reportViewer();
    $room = reportRoom();

    $this->actingAs($viewer->user)->post("/perfiles/{$room->id}/reportar", ['reason' => 'scam']);
    $this->actingAs($viewer->user)->post("/perfiles/{$room->id}/reportar", ['reason' => 'other']);

    expect(Report::count())->toBe(1);
});

test('the reason is required and must be a valid option', function (array $payload) {
    $viewer = reportViewer();
    $room = reportRoom();

    $this->actingAs($viewer->user)
        ->post("/perfiles/{$room->id}/reportar", $payload)
        ->assertSessionHasErrors('reason');

    expect(Report::count())->toBe(0);
})->with([
    'missing' => [[]],
    'unknown' => [['reason' => 'boring']],
]);

test('details longer than 500 characters are rejected', function () {
    $viewer = reportViewer();
    $room = reportRoom();

    $this->actingAs($viewer->user)
        ->post("/perfiles/{$room->id}/reportar", ['reason' => 'other', 'details' => str_repeat('a', 501)])
        ->assertSessionHasErrors('details');
});

test('reporting a profile that fails the hard filters answers 404', function () {
    $viewer = reportViewer();
    $tooExpensive = reportRoom(['room_rent' => 9000]);

    $this->actingAs($viewer->user)
        ->post("/perfiles/{$tooExpensive->id}/reportar", ['reason' => 'scam'])
        ->assertNotFound();

    expect(Report::count())->toBe(0);
});
