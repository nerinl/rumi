<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('the dashboard redirects authenticated users to explore', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/dashboard')->assertRedirect('/explorar');
});
