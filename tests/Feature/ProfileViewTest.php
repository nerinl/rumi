<?php

use App\Enums\ReportReason;
use App\Models\Interest;
use App\Models\Report;
use App\Models\RoomieProfile;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * Seeker with a 3,000 to 5,000 budget who accepts any neighborhood.
 */
function detailViewer(): RoomieProfile
{
    return RoomieProfile::factory()->seekingRoom()->create(['budget_min' => 3000, 'budget_max' => 5000]);
}

/**
 * A room that passes every hard filter against detailViewer().
 *
 * @param  array<string, mixed>  $attributes
 */
function detailRoom(array $attributes = []): RoomieProfile
{
    return RoomieProfile::factory()->offeringRoom()->create(['room_rent' => 3500, ...$attributes]);
}

test('mariana sees the breakdown, the explanation and the comparison of andrea', function () {
    $this->travelTo('2026-11-28');
    $this->seed();
    $mariana = User::query()->where('email', 'mariana@depamatch.test')->firstOrFail()->roomieProfile;
    $andrea = User::query()->where('email', 'andrea@depamatch.test')->firstOrFail()->roomieProfile;

    $this->actingAs($mariana->user)
        ->get("/perfiles/{$andrea->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('profiles/show')
            ->where('profile.first_name', 'Andrea')
            ->where('profile.score', 88)
            ->where('profile.explanation', 'Los dos tienen horario de día. La renta queda dentro de tu presupuesto. Piensan igual sobre las reuniones en casa. A tomar en cuenta: Andrea recibe visitas más seguido que tú.')
            ->where('profile.move_in_label', 'Disponible desde el 1 de diciembre')
            ->where('profile.room.neighborhood', 'Tequisquiapan')
            ->where('profile.room.rent_label', '$4,200 al mes')
            ->has('profile.breakdown', 8)
            ->where('profile.breakdown.0.key', 'schedule')
            ->where('profile.breakdown.0.points', 20)
            ->where('profile.breakdown.0.highlight', 'Horarios compatibles')
            ->where('profile.comparison.scales.0', [
                'key' => 'cleanliness',
                'label' => 'Orden',
                'min_label' => 'Me da igual el desorden',
                'max_label' => 'Necesito todo en su lugar',
                'viewer' => 4,
                'other' => 5,
            ])
            ->where('profile.comparison.facts.1', [
                'key' => 'home_office',
                'label' => 'Trabajo desde casa',
                'viewer' => 'No',
                'other' => 'Sí',
            ])
            ->where('profile.already_interested', false));
});

test('already_interested is true when the viewer already marked interest', function () {
    $viewer = detailViewer();
    $room = detailRoom();
    Interest::create(['from_profile_id' => $viewer->id, 'to_profile_id' => $room->id]);

    $this->actingAs($viewer->user)
        ->get("/perfiles/{$room->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('profile.already_interested', true));
});

test('the own profile answers 404', function () {
    $viewer = detailViewer();

    $this->actingAs($viewer->user)
        ->get("/perfiles/{$viewer->id}")
        ->assertNotFound();
});

test('an inactive profile answers 404', function () {
    $viewer = detailViewer();
    $inactive = RoomieProfile::factory()->offeringRoom()->inactive()->create(['room_rent' => 3500]);

    $this->actingAs($viewer->user)
        ->get("/perfiles/{$inactive->id}")
        ->assertNotFound();
});

test('a profile that fails the hard filters answers 404', function () {
    $viewer = detailViewer();
    $tooExpensive = detailRoom(['room_rent' => 9000]);

    $this->actingAs($viewer->user)
        ->get("/perfiles/{$tooExpensive->id}")
        ->assertNotFound();
});

test('a profile the viewer reported answers 404', function () {
    $viewer = detailViewer();
    $reported = detailRoom();
    Report::create([
        'reporter_profile_id' => $viewer->id,
        'reported_profile_id' => $reported->id,
        'reason' => ReportReason::Scam,
    ]);

    $this->actingAs($viewer->user)
        ->get("/perfiles/{$reported->id}")
        ->assertNotFound();
});

test('a user without a profile is sent to the questionnaire', function () {
    $room = detailRoom();

    $this->actingAs(User::factory()->create())
        ->get("/perfiles/{$room->id}")
        ->assertRedirect('/perfil/crear');
});
