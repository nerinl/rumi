<?php

use App\Models\Interest;
use App\Models\RoomieProfile;
use App\Models\User;

/**
 * Seeker with a 3,000 to 5,000 budget who accepts any neighborhood.
 */
function interestViewer(): RoomieProfile
{
    return RoomieProfile::factory()->seekingRoom()->create(['budget_min' => 3000, 'budget_max' => 5000]);
}

/**
 * A room that passes every hard filter against interestViewer().
 *
 * @param  array<string, mixed>  $attributes
 */
function interestRoom(array $attributes = []): RoomieProfile
{
    $room = RoomieProfile::factory()->offeringRoom()->create(['room_rent' => 3500, ...$attributes]);
    $room->user->update(['name' => 'Andrea Ramírez']);

    return $room;
}

test('marking interest twice does not duplicate it', function () {
    $viewer = interestViewer();
    $room = interestRoom();

    $this->actingAs($viewer->user)->post("/perfiles/{$room->id}/interes");
    $this->actingAs($viewer->user)->post("/perfiles/{$room->id}/interes");

    expect(Interest::query()
        ->where('from_profile_id', $viewer->id)
        ->where('to_profile_id', $room->id)
        ->count())->toBe(1);
});

test('interest without reciprocity goes back to explore and the profile leaves the feed', function () {
    $viewer = interestViewer();
    $room = interestRoom();

    $this->actingAs($viewer->user)
        ->get('/explorar')
        ->assertInertia(fn ($page) => $page->where('profiles.0.id', $room->id));

    $this->actingAs($viewer->user)
        ->post("/perfiles/{$room->id}/interes")
        ->assertRedirect('/explorar')
        ->assertSessionHas('success', 'Listo. Si Andrea también marca que le interesas, aparecerá en tus matches.')
        ->assertSessionMissing('new_match_id');

    $this->actingAs($viewer->user)
        ->get('/explorar')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->has('profiles', 0));
});

test('reciprocal interest goes to matches with new_match_id', function () {
    $viewer = interestViewer();
    $room = interestRoom();
    Interest::create(['from_profile_id' => $room->id, 'to_profile_id' => $viewer->id]);

    $this->actingAs($viewer->user)
        ->post("/perfiles/{$room->id}/interes")
        ->assertRedirect('/matches')
        ->assertSessionHas('new_match_id', $room->id);
});

test('interest in a profile that fails the hard filters answers 404', function () {
    $viewer = interestViewer();
    $tooExpensive = interestRoom(['room_rent' => 9000]);

    $this->actingAs($viewer->user)
        ->post("/perfiles/{$tooExpensive->id}/interes")
        ->assertNotFound();

    expect(Interest::count())->toBe(0);
});

test('interest in the own profile or an inactive one answers 404', function () {
    $viewer = interestViewer();
    $inactive = interestRoom(['is_active' => false]);

    $this->actingAs($viewer->user)->post("/perfiles/{$viewer->id}/interes")->assertNotFound();
    $this->actingAs($viewer->user)->post("/perfiles/{$inactive->id}/interes")->assertNotFound();

    expect(Interest::count())->toBe(0);
});

test('a user without a profile cannot mark interest', function () {
    $room = interestRoom();

    $this->actingAs(User::factory()->create())
        ->post("/perfiles/{$room->id}/interes")
        ->assertRedirect('/perfil/crear');
});
