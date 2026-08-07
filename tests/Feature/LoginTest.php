<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('displays the login form to guests', function () {
    $this->get(route('login'))->assertOk()->assertSee('Sign in to your account');
});

it('redirects authenticated users away from the login page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('login'))
        ->assertRedirect(route('home'));
});

it('authenticates a user with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'jane@example.com',
        'password' => 'secret-password',
    ]);

    $this->post(route('login.attempt'), [
        'email' => 'jane@example.com',
        'password' => 'secret-password',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($user);
});

it('redirects to the originally requested page after login', function () {
    User::factory()->create([
        'email' => 'jane@example.com',
        'password' => 'secret-password',
    ]);

    $this->get('/')->assertRedirect(route('login'));

    $this->post(route('login.attempt'), [
        'email' => 'jane@example.com',
        'password' => 'secret-password',
    ])->assertRedirect('/');

    $this->assertAuthenticated();
});

it('fails with an error when the credentials are invalid', function () {
    User::factory()->create(['email' => 'jane@example.com']);

    $this->from(route('login'))
        ->post(route('login.attempt'), [
            'email' => 'jane@example.com',
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('keeps the email after a failed login', function () {
    $this->from(route('login'))
        ->post(route('login.attempt'), [
            'email' => 'jane@example.com',
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'));

    $this->get(route('login'))->assertSee('jane@example.com');
});

it('requires an email and password', function (array $payload, string $field) {
    $this->post(route('login.attempt'), $payload)
        ->assertSessionHasErrors($field);
})->with([
    'missing email' => [[
        'email' => '',
        'password' => 'secret-password',
    ], 'email'],
    'invalid email' => [[
        'email' => 'not-an-email',
        'password' => 'secret-password',
    ], 'email'],
    'missing password' => [[
        'email' => 'jane@example.com',
        'password' => '',
    ], 'password'],
]);

it('throttles repeated login attempts', function () {
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post(route('login.attempt'), [
            'email' => 'jane@example.com',
            'password' => 'wrong-password',
        ]);
    }

    $this->post(route('login.attempt'), [
        'email' => 'jane@example.com',
        'password' => 'wrong-password',
    ])->assertTooManyRequests();
});

it('logs the user out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

it('requires authentication for the home page', function () {
    $this->get('/')->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->get('/')
        ->assertOk()
        ->assertSee('Welcome to My App');
});
