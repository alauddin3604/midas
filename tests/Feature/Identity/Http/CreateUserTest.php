<?php

declare(strict_types=1);

use Laravel\Sanctum\Sanctum;
use Modules\Identity\Domain\Enums\Role;

it('cannot create a user if unauthorized', function (): void {
    $member = createUser([
        'role' => Role::Member,
    ]);

    Sanctum::actingAs($member);

    $response = $this->postJson(route('v1.identity.users.store'), [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'Password#123',
        'role' => 'member',
    ]);

    assertProblemJson($response, 403, 'This action is unauthorized.');
});

it('cannot create a user if the email is already registered', function (): void {
    $admin = createUser([
        'role' => Role::Admin,
    ]);

    createUser([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'Password#123',
        'role' => 'member',
    ]);

    Sanctum::actingAs($admin);

    $response = $this->postJson(route('v1.identity.users.store'), [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'Password#123',
        'role' => 'member',
    ]);

    $response->assertUnprocessable();
    $response->assertInvalid([
        'email' => 'The email has already been taken',
    ]);
});

it('can create a user', function (): void {
    $admin = createUser([
        'role' => Role::Admin,
    ]);

    Sanctum::actingAs($admin);

    $response = $this->postJson(route('v1.identity.users.store'), [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'Password#123',
        'role' => 'member',
    ]);

    $response->assertCreated();

    $response->assertJson([
        'data' => [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'role' => 'Member',
        ],
    ]);
});
