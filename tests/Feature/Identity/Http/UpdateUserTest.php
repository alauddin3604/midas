<?php

declare(strict_types=1);

use Laravel\Sanctum\Sanctum;
use Modules\Identity\Domain\Enums\Role;
use Modules\Identity\Domain\Models\User;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\putJson;

it('can update a user', function (): void {
    $admin = createUser([
        'role' => Role::Admin,
    ]);

    $member = createUser();

    Sanctum::actingAs($admin);

    $response = putJson(route('v1.identity.users.update', $member->id), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => Role::Member->value,
    ]);
    $response->assertNoContent();

    assertDatabaseHas(User::class, [
        'id' => $member->id,
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => Role::Member->value,
    ]);
});

it('ignores updating email that is owned by the user', function (): void {
    $admin = createUser([
        'role' => Role::Admin,
    ]);

    $member = createUser();

    Sanctum::actingAs($admin);

    $response = putJson(route('v1.identity.users.update', $member), [
        'name' => 'Test User',
        'email' => $member->email,
        'role' => Role::Member,
    ]);
    $response->assertNoContent();
});

it('cannot update user if it does not exist', function (): void {
    $admin = createUser([
        'role' => Role::Admin,
    ]);

    Sanctum::actingAs($admin);

    $response = putJson(route('v1.identity.users.update', 999), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => Role::Member->value,
    ]);

    $response
        ->assertNotFound()
        ->assertJson([
            'message' => 'The requested URL or resource does not exist.',
        ]);
});

it('cannot update user if it using other user email', function (): void {
    $admin = createUser([
        'role' => Role::Admin,
    ]);

    $member = createUser();

    Sanctum::actingAs($admin);

    $response = putJson(route('v1.identity.users.update', $member->id), [
        'name' => 'Test User',
        'email' => $admin->email,
        'role' => Role::Member->value,
    ]);

    $response
        ->assertUnprocessable()
        ->assertInvalid([
            'email' => 'The email has already been taken.',
        ]);
});

it('cannot update its own role', function (): void {
    $admin = createUser([
        'role' => Role::Admin,
    ]);

    Sanctum::actingAs($admin);

    $response = putJson(route('v1.identity.users.update', $admin), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => Role::Member->value,
    ]);

    $response
        ->assertConflict()
        ->assertJson([
            'message' => 'You cannot change your own role.',
        ]);
});
