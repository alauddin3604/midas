<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Event;
use Modules\Identity\Domain\Events\UserAuthenticated;
use Modules\Identity\Domain\Events\UserAuthenticationFailed;

it('cannot authenticate user if email and password are missing', function (): void {
    $this->jsonApi()
        ->withHeader('Origin', config()->string('app.url'))
        ->withData([
            'type' => 'sessions',
            'attributes' => [
                'email' => '',
                'password' => '',
            ],
        ])
        ->post(route('v1.identity.sessions.store'))
        ->assertUnprocessable()
        ->assertErrors(422, [
            [
                'detail' => 'The email field is required.',
                'source' => [
                    'pointer' => '/data/attributes/email',
                ],
                'status' => '422',
                'title' => 'Unprocessable Entity',
            ],
            [
                'detail' => 'The password field is required.',
                'source' => [
                    'pointer' => '/data/attributes/password',
                ],
                'status' => '422',
                'title' => 'Unprocessable Entity',
            ],
        ]);
});

it('cannot authenticate user if email is invalid', function (): void {
    $this->jsonApi()
        ->withHeader('Origin', config()->string('app.url'))
        ->withData([
            'type' => 'sessions',
            'attributes' => [
                'email' => 'not-an-email',
                'password' => 'password',
            ],
        ])
        ->post(route('v1.identity.sessions.store'))
        ->assertUnprocessable()
        ->assertError(422, [
            'detail' => 'The email field must be a valid email address.',
            'source' => [
                'pointer' => '/data/attributes/email',
            ],
            'status' => '422',
            'title' => 'Unprocessable Entity',
        ]);
});

it('cannot authenticate user when invalid credentials', function (): void {
    Event::fake(UserAuthenticationFailed::class);
    $user = createUser();

    $data = [
            'type' => 'sessions',
            'attributes' => [
                'email' => $user->email,
                'password' => 'wrong-password',
            ],
        ];

    $this->jsonApi()
        ->expects('sessions')
        ->withHeader('Origin', config()->string('app.url'))
        ->withData($data)
        ->post(route('v1.identity.sessions.store'), $data)
        ->assertUnprocessable()
        ->assertError(422, [
            'detail' => 'The provided credentials are incorrect.',
            'source' => [
                'pointer' => '/data/attributes/email',
            ],
            'status' => '422',
            'title' => 'Unprocessable Entity',
        ]);

    $this->assertGuest('web');
    Event::assertDispatched(UserAuthenticationFailed::class, [
        'email' => $user->email,
    ]);
});

it('can authenticate user', function (): void {
    Event::fake(UserAuthenticated::class);
    $user = createUser();

    $data = [
            'type' => 'sessions',
            'attributes' => [
                'email' => $user->email,
                'password' => 'password',
            ],
        ];

    $this->jsonApi()
        ->expects('sessions')
        ->withHeader('Origin', config()->string('app.url'))
        ->withData($data)
        ->post(route('v1.identity.sessions.store'), $data)
        ->assertJson([
            'data' => [
                'attributes' => [
                    'userId' => $user->id,
                ],
            ],
        ]);

    $this->assertAuthenticatedAs($user, 'web');
    Event::assertDispatched(UserAuthenticated::class, [
        'userId' => $user->id,
    ]);
});
