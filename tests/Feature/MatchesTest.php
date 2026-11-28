<?php

use App\Models\RoomieProfile;
use App\Models\User;
use App\Services\Compatibility\CompatibilityService;
use Inertia\Testing\AssertableInertia as Assert;

function matchesProfile(string $email): RoomieProfile
{
    return User::query()->where('email', $email)->firstOrFail()->roomieProfile;
}

beforeEach(function () {
    $this->seed();
});

test('the prefilled message mentions the room of the other person when they have one', function () {
    $mariana = matchesProfile('mariana@depamatch.test');
    $lucia = matchesProfile('lucia@depamatch.test');
    $score = app(CompatibilityService::class)->evaluate($mariana, $lucia)->score;
    $message = "Hola Lucía, hicimos match en DepaMatch ({$score}% de compatibilidad). ¿Te late platicar sobre el cuarto en {$lucia->roomNeighborhood->name}?";

    $this->actingAs($mariana->user)
        ->get('/matches')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('matches/index')
            ->has('matches', 1)
            ->where('matches.0.id', $lucia->id)
            ->where('matches.0.first_name', 'Lucía')
            ->where('matches.0.score', $score)
            ->where('matches.0.whatsapp_url', "https://wa.me/52{$lucia->phone}?text=".rawurlencode($message)));
});

test('the prefilled message offers the own room when the viewer has it', function () {
    $lucia = matchesProfile('lucia@depamatch.test');

    $this->actingAs($lucia->user)
        ->get('/matches')
        ->assertInertia(fn (Assert $page) => $page
            ->where('matches.0.first_name', 'Mariana')
            ->where('matches.0.whatsapp_url', fn (string $url): bool => str_contains(
                rawurldecode($url),
                '¿Te gustaría platicar sobre el cuarto que tengo disponible?',
            )));
});
