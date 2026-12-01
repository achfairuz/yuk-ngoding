<?php

use App\Models\User;

beforeEach(function () {
    config(['yukngoding.admin_emails' => ['owner@yukngoding.test']]);
});

test('non-admin users get 403 on admin pages', function (string $uri) {
    $this->actingAs(User::factory()->create(['email' => 'client@example.com']));

    $this->get($uri)->assertForbidden();
})->with(['/dashboard', '/contacts', '/pricing']);

test('users flagged is_admin can open admin pages', function (string $uri) {
    $this->actingAs(User::factory()->admin()->create());

    $this->get($uri)->assertOk();
})->with(['/dashboard', '/contacts', '/pricing']);

test('users listed in ADMIN_EMAILS can open admin pages', function (string $uri) {
    $this->actingAs(User::factory()->create(['email' => 'Owner@YukNgoding.test']));

    $this->get($uri)->assertOk();
})->with(['/dashboard', '/contacts', '/pricing']);

test('guests are redirected to login from admin pages', function (string $uri) {
    $this->get($uri)->assertRedirect('/login');
})->with(['/dashboard', '/contacts', '/pricing']);

test('isAdmin checks the flag and the configured emails', function () {
    expect(User::factory()->make(['email' => 'a@example.com'])->isAdmin())->toBeFalse()
        ->and(User::factory()->admin()->make()->isAdmin())->toBeTrue()
        ->and(User::factory()->make(['email' => 'owner@yukngoding.test'])->isAdmin())->toBeTrue();
});

test('non-admin users only see settings in the sidebar', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/settings/profile')
        ->assertOk()
        ->assertDontSee(route('pricing.index'))
        ->assertDontSee(route('contacts.index'));
});
