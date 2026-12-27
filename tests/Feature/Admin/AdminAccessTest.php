<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

it('redirects guests to the admin login', function (string $route) {
    $this->get(route($route))->assertRedirect(route('admin.login'));
})->with(['admin.projects.index', 'admin.events.index', 'admin.projects.create', 'admin.events.create']);

it('shows the login page with a noindex header', function () {
    $this->get(route('admin.login'))
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('logs an admin in and out', function () {
    $user = User::factory()->create();

    $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('admin.home'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));

    $this->assertGuest();
});

it('rejects wrong credentials', function () {
    $user = User::factory()->create();

    $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'wrong'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
