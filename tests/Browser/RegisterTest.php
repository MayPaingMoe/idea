<?php

use Illuminate\Support\Facades\Auth;

test('register a user', function () {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'jd@gmail.com')
        ->fill('password', 'password123')
        ->click('Create Account')
        ->assertPathis('/');

    $this->assertAuthenticated();

    expect(Auth::user())->toMatchArray([
        'name' => 'John Doe',
        'email' => 'jd@gmail.com',
    ]);
});

test('requires a valid email', function () {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john123')
        ->fill('password', 'password123')
        ->click('Create Account')
        ->assertPathis('/register');

    // $this->assertAuthenticated();

});
