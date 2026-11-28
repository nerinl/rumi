<?php

use App\Models\RoomieProfile;
use App\Models\User;

/**
 * Inertia props travel inside the HTML of the page. These tests read that HTML,
 * the same thing anyone sees with "view source".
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

test('matches contains the phone of lucía and not the one of andrea before the match', function () {
    $mariana = privacyProfile('mariana@depamatch.test');
    $lucia = privacyProfile('lucia@depamatch.test');
    $andrea = privacyProfile('andrea@depamatch.test');

    $this->actingAs($mariana->user)
        ->get('/matches')
        ->assertOk()
        ->assertSee($lucia->phone)
        ->assertDontSee($andrea->phone);
});

test('the shared user carries no relations nor data of other users', function () {
    $mariana = privacyProfile('mariana@depamatch.test');

    $this->actingAs($mariana->user)
        ->get('/matches')
        ->assertDontSee($mariana->phone)
        ->assertInertia(fn ($page) => $page
            ->where('auth.user.id', $mariana->user->id)
            ->missing('auth.user.roomie_profile')
            ->missing('auth.user.password'));
});
