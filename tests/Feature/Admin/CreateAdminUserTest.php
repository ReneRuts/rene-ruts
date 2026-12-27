<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('refuses to create a duplicate admin', function () {
    User::factory()->create(['email' => 'rene@example.com']);

    $this->artisan('admin:create', ['--name' => 'René', '--email' => 'rene@example.com'])
        ->expectsOutputToContain('already exists')
        ->assertFailed();
});
