<?php

use App\Models\RoomieProfile;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * Inertia props travel inside the HTML of the page. These tests read that HTML,
 * the same thing anyone sees with "view source".
 */
function privacyProfile(string $email): RoomieProfile
{
    return User::query()->where('email', $email)->firstOrFail()->roomieProfile;
}

/**
 * What a visitor can read in the page source, with the viewer's own name, email and
 * phone replaced (they are allowed). json_encode writes "Ramírez" as "Ramírez",
 * so the Inertia page is added again with accents unescaped; otherwise a search for a
 * full name with accents would never fail.
 */
function privacySource(TestResponse $response, RoomieProfile $viewer): string
{
    $source = $response->getContent()."\n"
        .json_encode($response->viewData('page'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    return str_replace(
        [$viewer->user->name, $viewer->user->email, $viewer->phone],
        '[propio]',
        $source,
    );
}

/**
 * The pages Mariana walks through in the demo: home, explore, the detail of every
 * profile of her feed, her own profile and her matches.
 *
 * @return list<string>
 */
function privacyPagesOf(RoomieProfile $viewer): array
{
    $feedIds = collect(test()->actingAs($viewer->user)->get('/explorar')->viewData('page')['props']['profiles'])->pluck('id');

    expect($feedIds)->not->toBeEmpty();

    return ['/', '/explorar', ...$feedIds->map(fn (int $id): string => "/perfiles/{$id}"), '/mi-perfil', '/matches'];
}

/**
 * Every other user, with the profile loaded to read the phone.
 *
 * @return Collection<int, User>
 */
function privacyOtherUsers(RoomieProfile $viewer): Collection
{
    return User::query()->with('roomieProfile')->whereKeyNot($viewer->user_id)->get();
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

test('no page of the demo walk contains the phone or the email of another user, except match phones in matches', function () {
    $mariana = privacyProfile('mariana@depamatch.test');
    $matchPhones = RoomieProfile::query()->mutualMatchesOf($mariana)->pluck('phone');
    $others = privacyOtherUsers($mariana);

    expect($matchPhones)->not->toBeEmpty();

    foreach (privacyPagesOf($mariana) as $url) {
        $source = privacySource($this->actingAs($mariana->user)->get($url)->assertOk(), $mariana);

        foreach ($others as $other) {
            $this->assertStringNotContainsString($other->email, $source, "{$url} shows the email of {$other->email}");

            $phone = $other->roomieProfile?->phone;
            $allowed = $url === '/matches' && $matchPhones->contains($phone);

            if ($phone !== null && ! $allowed) {
                $this->assertStringNotContainsString($phone, $source, "{$url} shows the phone of {$other->email}");
            }
        }
    }
});

test('no page of the demo walk contains the full name of another user', function () {
    $mariana = privacyProfile('mariana@depamatch.test');
    $others = privacyOtherUsers($mariana);

    foreach (privacyPagesOf($mariana) as $url) {
        $source = privacySource($this->actingAs($mariana->user)->get($url)->assertOk(), $mariana);

        foreach ($others as $other) {
            $this->assertStringNotContainsString($other->name, $source, "{$url} shows the full name of {$other->email}");
        }
    }
});

test('the detail shows only the first name of the other person', function () {
    $mariana = privacyProfile('mariana@depamatch.test');
    $andrea = privacyProfile('andrea@depamatch.test');

    $source = privacySource($this->actingAs($mariana->user)->get("/perfiles/{$andrea->id}")->assertOk(), $mariana);

    expect($source)->toContain('Andrea')->not->toContain('Ramírez');
});

test('after the match with andrea her phone shows in matches and still not in explore nor her detail', function () {
    $mariana = privacyProfile('mariana@depamatch.test');
    $andrea = privacyProfile('andrea@depamatch.test');

    $this->actingAs($mariana->user)
        ->post("/perfiles/{$andrea->id}/interes")
        ->assertRedirect(route('matches.index'));

    expect(privacySource($this->get('/matches')->assertOk(), $mariana))->toContain($andrea->phone)
        ->and(privacySource($this->get('/explorar')->assertOk(), $mariana))->not->toContain($andrea->phone)
        ->and(privacySource($this->get("/perfiles/{$andrea->id}")->assertOk(), $mariana))->not->toContain($andrea->phone);
});

test('the shared auth user only carries the own attributes of mariana on every page', function () {
    $mariana = privacyProfile('mariana@depamatch.test');

    foreach (privacyPagesOf($mariana) as $url) {
        $this->actingAs($mariana->user)
            ->get($url)
            ->assertInertia(fn (Assert $page) => $page
                ->has('auth.user', fn (Assert $user) => $user
                    ->where('id', $mariana->user->id)
                    ->where('name', $mariana->user->name)
                    ->where('email', $mariana->user->email)
                    ->has('email_verified_at')
                    ->has('created_at')
                    ->has('updated_at')));
    }
});
