<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Modules\Identity\Domain\Enums\Role;
use Modules\Identity\Domain\Events\UserRegistered;
use Modules\Identity\Domain\Models\User;
use Modules\Identity\Infrastructure\Notifications\WelcomeAboard;

it('cannot create a user if unauthenticated', function (): void {
    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'Password#123',
                'role' => 'member',
            ],
        ])
        ->post(route('v1.identity.users.store'))
        ->assertError(401, [
            'detail' => 'Unauthenticated.',
            'status' => '401',
            'title' => 'Unauthorized',
        ]);
});

it('cannot create a user if unauthorized', function (): void {
    Sanctum::actingAs(createUser(['role' => Role::Member]));

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'Password#123',
                'role' => 'member',
            ],
        ])
        ->post(route('v1.identity.users.store'))
        ->assertError(403, [
            'detail' => 'This action is unauthorized.',
            'status' => '403',
            'title' => 'Forbidden',
        ]);
});

dataset('invalid user payloads', [
    'missing name' => [['name' => null], '/data/attributes/name'],
    'missing email' => [['email' => null], '/data/attributes/email'],
    'invalid email' => [['email' => 'not-an-email'], '/data/attributes/email'],
    'missing password' => [['password' => null], '/data/attributes/password'],
    'weak password' => [['password' => 'short'], '/data/attributes/password'],
    'invalid role' => [['role' => 'superuser'], '/data/attributes/role'],
]);

it('cannot create a user if type is wrong', function (): void {
    Sanctum::actingAs(createUser(['role' => Role::Admin]));

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'admins',
        ])
        ->post(route('v1.identity.users.store'))
        ->assertError(409, [
            'detail' => 'Resource type admins is not supported by this endpoint.',
            'source' => [
                'pointer' => '/data/type',
            ],
            'status' => '409',
            'title' => 'Not Supported',
        ]);
});

it('rejects invalid payloads', function (array $override, string $pointer): void {
    Sanctum::actingAs(createUser(['role' => Role::Admin]));

    $response = $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => array_merge([
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'Password#123',
                'role' => 'member',
            ], $override),
        ])
        ->post(route('v1.identity.users.store'));

    $response->assertStatus(422);
    expect($response->json('errors.0.source.pointer'))->toBe($pointer);
})->with('invalid user payloads');

it('cannot create a user if the email is already registered', function (): void {
    Sanctum::actingAs(createUser(['role' => Role::Admin]));

    createUser([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'Password#123',
        'role' => Role::Member,
    ]);

    $response = $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'Password#123',
                'role' => 'member',
            ],
        ])
        ->post(route('v1.identity.users.store'));

    $this->assertValidationErrors($response, [
        [
            'detail' => 'The email has already been taken.',
            'pointer' => '/data/attributes/email',
        ],
    ]);

    $this->assertDatabaseCount('users', 2);
});

it('can create a user', function (): void {
    Event::fake();

    $admin = createUser([
        'role' => Role::Admin,
    ]);

    Sanctum::actingAs($admin);

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'Password#123',
                'role' => 'member',
            ],
        ])
        ->post(route('v1.identity.users.store'))
        ->assertCreatedWithServerId(
            config('app.url').'/v1/users',
            [
                'type' => 'users',
                'attributes' => [
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                    'role' => 'Member',
                ],
            ]
        )
        ->assertJsonMissingPath('data.attributes.password');

    $this->assertDatabaseHas('users', [
        'email' => 'john@example.com',
        'role' => Role::Member,
    ]);

    expect(Hash::check('Password#123', User::where('email', 'john@example.com')->value('password')))->toBeTrue();

    Event::assertDispatched(UserRegistered::class);
});

it('notifies the created user', function (): void {
    Notification::fake();

    actingAsAdmin();

    $response = $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'Password#123',
                'role' => 'member',
            ],
        ])
        ->post(route('v1.identity.users.store'))
        ->assertCreatedWithServerId(
            config('app.url').'/v1/users',
            [
                'type' => 'users',
                'attributes' => [
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                    'role' => 'Member',
                ],
            ],
        );

    $user = User::query()->findOrFail($response->getId());

    Notification::assertSentTo($user, WelcomeAboard::class);
});
