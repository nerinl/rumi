<?php

use App\Enums\ProfileType;
use App\Models\Neighborhood;
use App\Models\RoomieProfile;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * A valid questionnaire payload shared by every profile type.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function roomieProfilePayload(array $overrides = []): array
{
    return [
        'age' => 24,
        'gender' => 'female',
        'occupation' => 'student',
        'occupation_detail' => 'Maestría en la UASLP',
        'bio' => null,
        'phone' => '444 123-4567',
        'schedule' => 'day',
        'cleanliness' => 4,
        'parties' => 2,
        'guests' => 2,
        'works_from_home' => false,
        'has_pets' => false,
        'accepts_pets' => true,
        'smokes' => false,
        'accepts_smokers' => false,
        'roommate_gender_preference' => 'female',
        'move_in_date' => now()->addWeek()->toDateString(),
        ...$overrides,
    ];
}

test('a user without a profile is sent from explore to the questionnaire', function () {
    $this->actingAs(User::factory()->create())
        ->get('/explorar')
        ->assertRedirect('/perfil/crear');
});

test('a user with a profile can open explore', function () {
    $profile = RoomieProfile::factory()->create();

    $this->actingAs($profile->user)
        ->get('/explorar')
        ->assertOk();
});

test('the questionnaire receives the form options', function () {
    Neighborhood::factory()->create(['name' => 'Tequisquiapan']);

    $this->actingAs(User::factory()->create())
        ->get('/perfil/crear')
        ->assertInertia(fn (Assert $page) => $page
            ->component('roomie-profile/create')
            ->has('options.types', 3)
            ->has('options.schedules.0.description')
            ->where('options.neighborhoods.0.name', 'Tequisquiapan'));
});

test('a user who already has a profile cannot open the questionnaire again', function () {
    $profile = RoomieProfile::factory()->create();

    $this->actingAs($profile->user)
        ->get('/perfil/crear')
        ->assertRedirect('/explorar');
});

test('a seeker profile keeps budget and neighborhoods and drops room fields', function () {
    $user = User::factory()->create();
    $centro = Neighborhood::factory()->create();
    $jardin = Neighborhood::factory()->create();

    $this->actingAs($user)
        ->post('/perfil', roomieProfilePayload([
            'type' => 'seeking_room',
            'budget_min' => 3500,
            'budget_max' => 5000,
            'neighborhood_ids' => [$centro->id, $jardin->id],
            'room_neighborhood_id' => $centro->id,
            'room_rent' => 4000,
            'room_furnished' => true,
        ]))
        ->assertRedirect('/explorar')
        ->assertSessionHas('success', 'Tu perfil está listo. Estas son las personas más compatibles contigo.');

    $profile = $user->roomieProfile()->firstOrFail();

    expect($profile->type)->toBe(ProfileType::SeekingRoom)
        ->and($profile->phone)->toBe('4441234567')
        ->and($profile->budget_min)->toBe(3500)
        ->and($profile->budget_max)->toBe(5000)
        ->and($profile->room_neighborhood_id)->toBeNull()
        ->and($profile->room_rent)->toBeNull()
        ->and($profile->room_furnished)->toBeNull()
        ->and($profile->preferredNeighborhoods()->pluck('neighborhoods.id')->sort()->values()->all())
        ->toBe([$centro->id, $jardin->id]);
});

test('a room profile keeps room fields and drops budget and neighborhoods', function () {
    $user = User::factory()->create();
    $tequis = Neighborhood::factory()->create();

    $this->actingAs($user)
        ->post('/perfil', roomieProfilePayload([
            'type' => 'offering_room',
            'budget_min' => 3500,
            'budget_max' => 5000,
            'neighborhood_ids' => [$tequis->id],
            'room_neighborhood_id' => $tequis->id,
            'room_rent' => 4200,
            'room_furnished' => true,
            'room_private_bathroom' => false,
            'room_description' => 'Cuarto con ventana a la calle.',
        ]))
        ->assertRedirect('/explorar');

    $profile = $user->roomieProfile()->firstOrFail();

    expect($profile->type)->toBe(ProfileType::OfferingRoom)
        ->and($profile->room_neighborhood_id)->toBe($tequis->id)
        ->and($profile->room_rent)->toBe(4200)
        ->and($profile->room_furnished)->toBeTrue()
        ->and($profile->room_private_bathroom)->toBeFalse()
        ->and($profile->room_description)->toBe('Cuarto con ventana a la calle.')
        ->and($profile->budget_min)->toBeNull()
        ->and($profile->budget_max)->toBeNull()
        ->and($profile->preferredNeighborhoods()->count())->toBe(0);
});

test('an invalid questionnaire creates nothing', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from('/perfil/crear')
        ->post('/perfil', roomieProfilePayload([
            'type' => 'offering_room',
            'phone' => '12345',
            'move_in_date' => now()->subDay()->toDateString(),
        ]))
        ->assertRedirect('/perfil/crear')
        ->assertSessionHasErrors(['phone', 'move_in_date', 'room_neighborhood_id', 'room_rent'])
        ->assertSessionDoesntHaveErrors(['budget_min', 'budget_max']);

    expect(RoomieProfile::count())->toBe(0);
});
