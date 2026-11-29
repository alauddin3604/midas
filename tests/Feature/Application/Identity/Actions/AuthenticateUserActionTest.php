<?php

declare(strict_types=1);

use Application\Identity\Actions\AuthenticateUserAction;
use Application\Identity\Exceptions\InvalidCredentials;
use Application\Identity\Payloads\AuthenticateUserPayload;
use Database\Factories\UserFactory;
use Domain\Identity\Events\UserAuthenticated;
use Domain\Identity\Events\UserAuthenticationFailed;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Event;
use Rappasoft\LaravelAuthenticationLog\Models\AuthenticationLog;

use function Pest\Laravel\assertDatabaseHas;

it('returns the user and dispatches an authenticated event', function (): void {
    Event::fake([
        UserAuthenticated::class,
        UserAuthenticationFailed::class,
        Login::class,
    ]);

    $user = UserFactory::new()->create();

    $authenticated = App::make(AuthenticateUserAction::class)->execute(
        new AuthenticateUserPayload($user->email, 'password'),
    );

    expect($authenticated->is($user))->toBeTrue();
    Event::assertDispatched(UserAuthenticated::class, fn (UserAuthenticated $event): bool => $event->userId === $user->id);
    Event::assertDispatched(Login::class, [
        'guard' => 'sanctum',
        'user' => $user,
        'remember' => false,
    ]);
    Event::assertNotDispatched(UserAuthenticationFailed::class);
});

it('dispatches a failed event for a wrong password', function (): void {
    Event::fake([UserAuthenticated::class, UserAuthenticationFailed::class]);
    $user = UserFactory::new()->create();

    try {
        App::make(AuthenticateUserAction::class)->execute(
            new AuthenticateUserPayload($user->email, 'wrong-password'),
        );
    } finally {
        Event::assertDispatched(UserAuthenticationFailed::class, fn (UserAuthenticationFailed $event): bool => $event->email === $user->email);
        Event::assertNotDispatched(UserAuthenticated::class);
    }
})->throws(InvalidCredentials::class);

it('dispatches a failed event for an unknown email', function (): void {
    Event::fake([UserAuthenticated::class, UserAuthenticationFailed::class]);

    try {
        App::make(AuthenticateUserAction::class)->execute(
            new AuthenticateUserPayload('nobody@example.com', 'password'),
        );
    } finally {
        Event::assertDispatched(UserAuthenticationFailed::class, fn (UserAuthenticationFailed $event): bool => $event->email === 'nobody@example.com');
    }
})->throws(InvalidCredentials::class);

it('logs the user authentication', function (): void {
    Event::fake([
        UserAuthenticated::class,
        UserAuthenticationFailed::class,
    ]);

    $user = UserFactory::new()->createOne();

    resolve(AuthenticateUserAction::class)->execute(
        new AuthenticateUserPayload($user->email, 'password'),
    );

    assertDatabaseHas(AuthenticationLog::class, [
        'authenticatable_id' => $user->id,
        'authenticatable_type' => $user->getMorphClass(),
        'login_successful' => true,
    ]);
});
