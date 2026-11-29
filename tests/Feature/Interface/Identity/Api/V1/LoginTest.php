<?php

declare(strict_types=1);

use Domain\Identity\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\postJson;
use function Pest\Laravel\travel;
use function Pest\Laravel\withHeaders;
use function Pest\Laravel\withToken;

it('logs an app user in with valid credentials', function () {
    $user = User::factory()->create(['email' => 'jane@example.com']);

    $response = postJson(route('v1.login'), ['email' => 'jane@example.com', 'password' => 'password'])
        ->assertOk()
        ->assertJsonStructure(['data' => ['token']]);

    expect($user->tokens)->toHaveCount(1);

    withToken($response->json('data.token'))
        ->postJson(route('v1.logout'))
        ->assertNoContent();
});

it('logs a web user in with valid credentials', function () {
    Event::fake(Login::class);

    $user = User::factory()->createOne(['email' => 'jane@example.com']);

    withHeaders(['Origin' => config()->string('app.url')])
        ->postJson(route('v1.login'), ['email' => 'jane@example.com', 'password' => 'password'])
        ->assertNoContent();

    expect($user->tokens)->toHaveCount(0);

    Event::assertDispatched(Login::class, [
        'guard' => 'web',
        'user' => $user,
    ]);
});

it('rejects a wrong password', function () {
    User::factory()->create(['email' => 'jane@example.com']);

    postJson(route('v1.login'), ['email' => 'jane@example.com', 'password' => 'wrong'])
        ->assertUnprocessable()
        ->assertExactJson([
            'message' => 'Validation failed.',
            'errors' => ['email' => ['The provided credentials are incorrect.']],
        ]);

    assertDatabaseCount('personal_access_tokens', 0);
});

it('rejects an unknown email', function () {
    postJson(route('v1.login'), ['email' => 'nobody@example.com', 'password' => 'password'])
        ->assertUnprocessable()
        ->assertInvalid(['email' => 'The provided credentials are incorrect.']);
});

it('validates the payload', function () {
    postJson(route('v1.login'), [])
        ->assertUnprocessable()
        ->assertInvalid(['email', 'password']);
});

it('throttles repeated attempts', function () {
    foreach (range(1, 5) as $ignored) {
        postJson(route('v1.login'), ['email' => 'a@example.com', 'password' => $ignored]);
    }

    postJson(route('v1.login'), ['email' => 'a@example.com', 'password' => 'x'])
        ->assertTooManyRequests();
});

it('issues tokens that stop working after the configured expiration', function () {
    config(['sanctum.expiration' => 60]);
    User::factory()->create(['email' => 'jane@example.com']);

    $token = postJson(route('v1.login'), ['email' => 'jane@example.com', 'password' => 'password'])
        ->json('data.token');

    travel(61)->minutes();

    withToken($token)->postJson(route('v1.logout'))->assertUnauthorized();
});
