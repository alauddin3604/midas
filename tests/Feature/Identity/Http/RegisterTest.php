<?php

declare(strict_types=1);

use Modules\Identity\Domain\Enums\Role;
use Modules\Identity\Domain\Models\User;

it('registers a member', function (): void {
    $this->postJson(route('v1.identity.register'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'secret-password',
    ])
        ->assertCreated()
        ->assertJsonPath('data.email', 'jane@example.com')
        ->assertJsonPath('data.role', 'Member')
        ->assertJsonMissingPath('data.password');

    $this->assertDatabaseHas('users', ['email' => 'jane@example.com']);
});

it('ignores a role sent by the client', function (): void {
    $this->postJson(route('v1.identity.register'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'secret-password',
        'role' => 'admin',
    ])->assertCreated();

    expect(User::query()->firstOrFail()->role)->toBe(Role::Member);
});

it('answers 409 for an email that is already registered', function (): void {
    User::factory()->create(['email' => 'jane@example.com']);

    $this->postJson(route('v1.identity.register'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'secret-password',
    ])
        ->assertUnprocessable()
        ->assertInvalid([
            'email' => 'The email has already been taken.',
        ]);
});

it('validates the payload', function (): void {
    $this->postJson(route('v1.identity.register'), [])
        ->assertUnprocessable()
        ->assertInvalid(['name', 'email', 'password']);
});
