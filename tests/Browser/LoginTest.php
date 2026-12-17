<?php

use App\Models\User;

// use Illuminate\Support\Facades\Auth;

it('login a user', function () {

    $user = User::factory()->create(['password' => 'password123']);

    visit('/login')
        // ->fill('name', 'John Doe')
        ->fill('email', $user->email)
        ->fill('password', 'password123')
        ->click('@login-button')
        ->assertPathis('/');

    $this->assertAuthenticated();

});

it('logs out a user', function () {

    $user = User::factory()->create();

    $this->actingAs($user);

    visit('/')->click('Log out');

    $this->assertGuest();

});
