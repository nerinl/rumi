<?php

use App\Models\RoomieProfile;
use App\Models\User;
use App\Services\ExploreFeed;

/**
 * Guards the demo from docs/06-DATOS-SEMILLA.md, section 4. If weights or seed data
 * change, this fails before the demo fails live.
 */
function demoProfile(string $email): RoomieProfile
{
    return User::query()->where('email', $email)->firstOrFail()->roomieProfile;
}

test('mariana sees the six demo rooms in order with their scores and nothing else', function () {
    $this->seed();

    $feed = app(ExploreFeed::class)->for(demoProfile('mariana@depamatch.test'));

    expect($feed->map(fn (array $entry): array => [$entry[0]->user->name, $entry[1]->score])->all())->toBe([
        ['Andrea Ramírez', 88],
        ['Daniela Torres', 80],
        ['Fernanda Ruiz', 79],
        ['Regina Castillo', 76],
        ['Karla Méndez', 67],
        ['Itzel Hernández', 54],
    ]);
});

test('sofía, paola and lucía do not appear in the feed of mariana', function () {
    $this->seed();
    $hiddenIds = [
        demoProfile('sofia@depamatch.test')->id,
        demoProfile('paola@depamatch.test')->id,
        demoProfile('lucia@depamatch.test')->id,
    ];

    $feedIds = app(ExploreFeed::class)->for(demoProfile('mariana@depamatch.test'))
        ->map(fn (array $entry): int => $entry[0]->id);

    expect($feedIds->intersect($hiddenIds)->all())->toBe([]);
});

test('mariana starts with exactly one match, lucía', function () {
    $this->seed();
    $mariana = demoProfile('mariana@depamatch.test');

    $matches = RoomieProfile::query()
        ->whereHas('sentInterests', fn ($query) => $query->where('to_profile_id', $mariana->id))
        ->whereHas('receivedInterests', fn ($query) => $query->where('from_profile_id', $mariana->id))
        ->get();

    expect($matches->modelKeys())->toBe([demoProfile('lucia@depamatch.test')->id]);
});

test('after mariana marks interest in andrea she has two matches', function () {
    $this->seed();
    $mariana = demoProfile('mariana@depamatch.test');
    $andrea = demoProfile('andrea@depamatch.test');

    $this->actingAs($mariana->user)
        ->post("/perfiles/{$andrea->id}/interes")
        ->assertRedirect('/matches')
        ->assertSessionHas('new_match_id', $andrea->id);

    expect(RoomieProfile::query()->mutualMatchesOf($mariana)->pluck('id')->sort()->values()->all())
        ->toBe(collect([$andrea->id, demoProfile('lucia@depamatch.test')->id])->sort()->values()->all());
});

test('the seeders create the 14 demo profiles and 40 generated ones', function () {
    $this->seed();

    expect(RoomieProfile::count())->toBe(54);
});

test('andrea gets the configured demo whatsapp phone as 10 digits', function () {
    config(['depamatch.demo_whatsapp_phone' => '+52 (444) 123-4567']);

    $this->seed();

    expect(demoProfile('andrea@depamatch.test')->phone)->toBe('4441234567');
});
