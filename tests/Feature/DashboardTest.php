<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('admin users can visit the dashboard', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get('/dashboard')->assertOk();
});

test('non-admin users cannot visit the dashboard', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/dashboard')->assertForbidden();
});
