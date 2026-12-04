<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Modules\Identity\Domain\Enums\Role;
use Modules\Identity\Domain\Models\User;

it('cannot update a user if unauthenticated', function (): void {
    $member = createUser();

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'id' => $member->id,
            'attributes' => [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'role' => Role::Member->value,
            ],
        ])
        ->patch(route('v1.identity.users.update', $member->id))
        ->assertError(401, [
            'detail' => 'Unauthenticated.',
            'status' => '401',
            'title' => 'Unauthorized',
        ]);
});

it('cannot update a user if unauthorized', function (): void {
    $member = createUser();
    Sanctum::actingAs($member);
    $otherMember = createUser();

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'id' => $otherMember->id,
            'attributes' => [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'role' => Role::Member->value,
            ],
        ])
        ->patch(route('v1.identity.users.update', $otherMember->id))
        ->assertError(403, [
            'detail' => 'You do not have permission to update this resource.',
            'status' => '403',
            'title' => 'Forbidden',
        ]);
});

it('can update a user', function (): void {
    Sanctum::actingAs(createAdmin());

    $member = createUser();

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'id' => $member->id,
            'attributes' => [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'role' => Role::Member->value,
            ],
        ])
        ->patch(route('v1.identity.users.update', $member->id))
        ->assertNoContent();

    $this->assertDatabaseHas(User::class, [
        'id' => $member->id,
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => Role::Member->value,
    ]);
});

it('can update a user if it is own account', function (): void {
    $member = createUser();
    Sanctum::actingAs($member);

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'id' => $member->id,
            'attributes' => [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'role' => Role::Member->value,
            ],
        ])
        ->patch(route('v1.identity.users.update', $member->id))
        ->assertNoContent();

    $this->assertDatabaseHas(User::class, [
        'id' => $member->id,
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => Role::Member->value,
    ]);
});

it('ignores updating email that is owned by the user', function (): void {
    Sanctum::actingAs(createAdmin());

    $member = createUser();

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'id' => $member->id,
            'attributes' => [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'role' => Role::Member->value,
            ],
        ])
        ->patch(route('v1.identity.users.update', $member->id))
        ->assertNoContent();
});

it('cannot update user if it does not exist', function (): void {
    Sanctum::actingAs(createAdmin());

    $missingId = (string) Str::uuid();

    $response = $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'id' => $missingId,
            'attributes' => [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'role' => Role::Member->value,
            ],
        ])
        ->patch(route('v1.identity.users.update', $missingId));

    $response->assertError(404, [
        'detail' => 'The requested resource does not exist.',
        'status' => '404',
        'title' => 'Not Found',
    ]);
});

it('cannot update a user if the id in the body does not match the url', function (): void {
    Sanctum::actingAs(createAdmin());

    $member = createUser();
    $other = createUser();

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'id' => $other->id,
            'attributes' => [
                'name' => 'Test User',
            ],
        ])
        ->patch(route('v1.identity.users.update', $member->id))
        ->assertError(409, [
            'detail' => 'Resource id '.$other->id.' is not supported by this endpoint.',
            'status' => '409',
            'title' => 'Not Supported',
        ]);

    $this->assertDatabaseMissing(User::class, [
        'id' => $member->id,
        'name' => 'Test User',
    ]);

    $this->assertDatabaseMissing(User::class, [
        'id' => $other->id,
        'name' => 'Test User',
    ]);
});

it('cannot update user if it using other user email', function (): void {
    $admin = createAdmin();
    Sanctum::actingAs($admin);

    $member = createUser();

    $response = $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'id' => $member->id,
            'attributes' => [
                'name' => 'Test User',
                'email' => $admin->email,
                'role' => Role::Member->value,
            ],
        ])
        ->patch(route('v1.identity.users.update', $member->id));

    $this->assertValidationErrors($response, [
        [
            'pointer' => '/data/attributes/email',
            'detail' => 'The email has already been taken.',
        ],
    ]);
});

it('cannot update its own role', function (): void {
    $admin = createAdmin();
    Sanctum::actingAs($admin);

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'id' => $admin->id,
            'attributes' => [
                'name' => 'Test User',
                'email' => $admin->email,
                'role' => Role::Member->value,
            ],
        ])
        ->patch(route('v1.identity.users.update', $admin->id))
        ->assertError(409, [
            'detail' => 'You cannot change your own role.',
            'title' => 'Conflict',
            'status' => '409',
        ]);
});
