<?php

use App\Enums\Occupation;
use App\Models\RoomieProfile;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('mariana sees andrea first with 88', function () {
    $this->seed();
    $mariana = User::query()->where('email', 'mariana@depamatch.test')->firstOrFail();

    $this->actingAs($mariana)
        ->get('/explorar')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('explore/index')
            ->has('profiles', 6)
            ->where('profiles.0.first_name', 'Andrea')
            ->where('profiles.0.initials', 'AR')
            ->where('profiles.0.score', 88)
            ->where('profiles.0.score_label', 'Muy compatibles')
            ->where('profiles.0.occupation', 'Diseñadora gráfica')
            ->where('profiles.0.neighborhoods', ['Tequisquiapan'])
            ->where('profiles.0.money_label', 'Renta: $4,200')
            ->where('profiles.0.highlights', ['Horarios compatibles', 'Dentro del presupuesto', 'Igual con las reuniones']));
});

test('a seeker without preferred neighborhoods arrives with an empty list and the occupation label', function () {
    $viewer = RoomieProfile::factory()->offeringRoom()->create(['room_rent' => 3500]);
    RoomieProfile::factory()->seekingRoom()->create([
        'budget_min' => 3000,
        'budget_max' => 5000,
        'occupation' => Occupation::Student,
        'occupation_detail' => null,
    ]);

    $this->actingAs($viewer->user)
        ->get('/explorar')
        ->assertInertia(fn (Assert $page) => $page
            ->has('profiles', 1)
            ->where('profiles.0.neighborhoods', [])
            ->where('profiles.0.occupation', 'Estudiante')
            ->where('profiles.0.money_label', 'Presupuesto: $3,000 a $5,000'));
});
