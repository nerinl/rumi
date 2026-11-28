<?php

use App\Models\Interest;
use App\Models\RoomieProfile;

test('the phone is never serialized', function () {
    $profile = RoomieProfile::factory()->create(['phone' => '4440001234']);

    expect($profile->toArray())->not->toHaveKey('phone')
        ->and($profile->toJson())->not->toContain('4440001234');
});

test('a match requires interest in both directions', function () {
    $mariana = RoomieProfile::factory()->create();
    $andrea = RoomieProfile::factory()->offeringRoom()->create();

    Interest::create(['from_profile_id' => $andrea->id, 'to_profile_id' => $mariana->id]);

    expect($mariana->isMutualMatchWith($andrea))->toBeFalse()
        ->and($andrea->isMutualMatchWith($mariana))->toBeFalse();

    Interest::create(['from_profile_id' => $mariana->id, 'to_profile_id' => $andrea->id]);

    expect($mariana->isMutualMatchWith($andrea))->toBeTrue()
        ->and($andrea->isMutualMatchWith($mariana))->toBeTrue();
});

test('only offering room profiles have a room', function () {
    expect(RoomieProfile::factory()->offeringRoom()->make()->hasRoom())->toBeTrue()
        ->and(RoomieProfile::factory()->seekingRoom()->make()->hasRoom())->toBeFalse()
        ->and(RoomieProfile::factory()->seekingPartner()->make()->hasRoom())->toBeFalse();
});

test('the whatsapp url uses the mexican prefix and encodes the message', function () {
    $profile = RoomieProfile::factory()->make(['phone' => '4441234567']);

    expect($profile->whatsappUrl('Hola, vi tu perfil en DepaMatch'))
        ->toBe('https://wa.me/524441234567?text=Hola%2C%20vi%20tu%20perfil%20en%20DepaMatch');
});
