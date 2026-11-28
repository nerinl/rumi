<?php

use App\Models\RoomieProfile;
use App\Models\User;

/**
 * Inertia props travel inside the HTML of the page. These tests read that HTML,
 * the same thing anyone sees with "view source".
 *
 * TODO(post-hackaton): la fase 6 agrega que /matches solo muestra el teléfono en matches mutuos.
 */
function privacyProfile(string $email): RoomieProfile
{
    return User::query()->where('email', $email)->firstOrFail()->roomieProfile;
}

beforeEach(function () {
    config(['depamatch.demo_whatsapp_phone' => '4449876543']);
    $this->seed();
});

test('explore does not contain the phone or the email of andrea', function () {
    $mariana = privacyProfile('mariana@depamatch.test');
    $andrea = privacyProfile('andrea@depamatch.test');

    $this->actingAs($mariana->user)
        ->get('/explorar')
        ->assertOk()
        ->assertSee('Andrea')
        ->assertDontSee($andrea->phone)
        ->assertDontSee($andrea->user->email);
});

test('explore does not contain the phone of any other user', function () {
    $mariana = privacyProfile('mariana@depamatch.test');
    $response = $this->actingAs($mariana->user)->get('/explorar')->assertOk();

    RoomieProfile::query()->whereKeyNot($mariana->id)->pluck('phone')
        ->each(fn (string $phone) => $response->assertDontSee($phone));
});

test('the detail of andrea does not contain her phone or her email', function () {
    $mariana = privacyProfile('mariana@depamatch.test');
    $andrea = privacyProfile('andrea@depamatch.test');

    $this->actingAs($mariana->user)
        ->get("/perfiles/{$andrea->id}")
        ->assertOk()
        ->assertSee('Andrea')
        ->assertDontSee($andrea->phone)
        ->assertDontSee($andrea->user->email);
});
