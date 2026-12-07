<?php

declare(strict_types=1);

use Modules\Identity\Domain\Enums\Role;
use Modules\Identity\Domain\Models\User;
use Modules\Identity\Infrastructure\Database\Factories\UserFactory;

it('registers a member', function (): void {
    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'password' => 'secret-password',
            ],
        ])
        ->post(route('v1.identity.users.register'))
        ->assertCreated()
        ->assertJsonPath('data.attributes.email', 'jane@example.com')
        ->assertJsonPath('data.attributes.role', 'Member')
        ->assertJsonMissingPath('data.attributes.password');

    $this->assertDatabaseHas('users', ['email' => 'jane@example.com']);
});

it('ignores a role sent by the client', function (): void {
    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'password' => 'secret-password',
                'role' => 'admin',
            ],
        ])
        ->post(route('v1.identity.users.register'))
        ->assertCreated()
        ->assertJsonPath('data.attributes.role', 'Member');

    expect(User::query()->firstOrFail()->role)->toBe(Role::Member);
});

it('rejects an email that is already registered', function (): void {
    UserFactory::new()->create(['email' => 'jane@example.com']);

    $response = $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'password' => 'secret-password',
            ],
        ])
        ->post(route('v1.identity.users.register'));

    $this->assertValidationErrors($response, [
        [
            'pointer' => '/data/attributes/email',
            'detail' => 'The email has already been taken.',
        ],
    ]);
});
