<?php

use App\Enums\ProfileType;
use App\Models\Neighborhood;
use App\Models\RoomieProfile;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are sent to the login page from my profile', function () {
    $this->get('/mi-perfil')->assertRedirect('/login');
});

test('a user without a profile is sent from my profile to the questionnaire', function () {
    $this->actingAs(User::factory()->create())
        ->get('/mi-perfil')
        ->assertRedirect('/perfil/crear');
});

test('the edit page receives the saved profile as form values', function () {
    $centro = Neighborhood::factory()->create();
    $profile = RoomieProfile::factory()->seekingRoom()->create([
        'phone' => '4441234567',
        'budget_min' => 3500,
        'budget_max' => 5000,
        'move_in_date' => '2026-12-15',
    ]);
    $profile->preferredNeighborhoods()->attach($centro);

    $this->actingAs($profile->user)
        ->get('/mi-perfil')
        ->assertInertia(fn (Assert $page) => $page
            ->component('roomie-profile/edit')
            ->where('profile.type', 'seeking_room')
            ->where('profile.phone', '4441234567')
            ->where('profile.budget_min', '3500')
            ->where('profile.budget_max', '5000')
            ->where('profile.neighborhood_ids', [$centro->id])
            ->where('profile.move_in_date', '2026-12-15')
            ->where('profile.room_neighborhood_id', '')
            ->has('options.types', 3));
});

test('changing from seeker to room owner drops budget and neighborhoods', function () {
    $centro = Neighborhood::factory()->create();
    $tequis = Neighborhood::factory()->create();
    $profile = RoomieProfile::factory()->seekingRoom()->create();
    $profile->preferredNeighborhoods()->attach($centro);

    $this->actingAs($profile->user)
        ->put('/mi-perfil', roomieProfilePayload([
            'type' => 'offering_room',
            'budget_min' => 3500,
            'budget_max' => 5000,
            'neighborhood_ids' => [$centro->id],
            'room_neighborhood_id' => $tequis->id,
            'room_rent' => 4200,
            'room_furnished' => true,
            'room_private_bathroom' => false,
        ]))
        ->assertRedirect('/mi-perfil')
        ->assertSessionHas('success', 'Cambios guardados.');

    $profile->refresh();

    expect($profile->type)->toBe(ProfileType::OfferingRoom)
        ->and($profile->room_neighborhood_id)->toBe($tequis->id)
        ->and($profile->room_rent)->toBe(4200)
        ->and($profile->budget_min)->toBeNull()
        ->and($profile->budget_max)->toBeNull()
        ->and($profile->preferredNeighborhoods()->count())->toBe(0);
});

test('changing from room owner to seeker drops room fields and syncs neighborhoods', function () {
    $centro = Neighborhood::factory()->create();
    $jardin = Neighborhood::factory()->create();
    $profile = RoomieProfile::factory()->offeringRoom()->create(['room_description' => 'Cuarto con luz.']);

    $this->actingAs($profile->user)
        ->put('/mi-perfil', roomieProfilePayload([
            'type' => 'seeking_partner',
            'budget_min' => 3000,
            'budget_max' => 4500,
            'neighborhood_ids' => [$centro->id, $jardin->id],
        ]))
        ->assertRedirect('/mi-perfil');

    $profile->refresh();

    expect($profile->type)->toBe(ProfileType::SeekingPartner)
        ->and($profile->budget_min)->toBe(3000)
        ->and($profile->budget_max)->toBe(4500)
        ->and($profile->room_neighborhood_id)->toBeNull()
        ->and($profile->room_rent)->toBeNull()
        ->and($profile->room_furnished)->toBeNull()
        ->and($profile->room_private_bathroom)->toBeNull()
        ->and($profile->room_description)->toBeNull()
        ->and($profile->preferredNeighborhoods()->pluck('neighborhoods.id')->sort()->values()->all())
        ->toBe([$centro->id, $jardin->id]);
});

test('a past move-in date that was already saved can be kept', function () {
    $pastDate = now()->subMonth()->toDateString();
    $profile = RoomieProfile::factory()->seekingRoom()->create(['move_in_date' => $pastDate]);

    $this->actingAs($profile->user)
        ->put('/mi-perfil', roomieProfilePayload([
            'type' => 'seeking_room',
            'budget_min' => 3000,
            'budget_max' => 4500,
            'move_in_date' => $pastDate,
            'cleanliness' => 2,
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect('/mi-perfil');

    expect($profile->refresh()->cleanliness)->toBe(2);
});

test('a new move-in date in the past is rejected', function () {
    $profile = RoomieProfile::factory()->seekingRoom()->create(['move_in_date' => now()->subMonth()->toDateString()]);

    $this->actingAs($profile->user)
        ->from('/mi-perfil')
        ->put('/mi-perfil', roomieProfilePayload([
            'type' => 'seeking_room',
            'budget_min' => 3000,
            'budget_max' => 4500,
            'move_in_date' => now()->subDay()->toDateString(),
        ]))
        ->assertRedirect('/mi-perfil')
        ->assertSessionHasErrors('move_in_date');
});
