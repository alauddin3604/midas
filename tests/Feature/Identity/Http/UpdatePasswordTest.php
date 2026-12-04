<?php

use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

it('cannot update the password if user is not authenticated', function (): void {
    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'currentPassword' => 'password',
            'newPassword' => 'newPassword',
            'newPasswordConfirmation' => 'newPassword',
        ])
        ->put(route('v1.identity.users.password.update'))
        ->assertError(401, [
            'detail' => 'Unauthenticated.',
            'status' => '401',
            'title' => 'Unauthorized',
        ]);
});

it('rejects invalid passwords', function (mixed $password, mixed $confirmation, string $error): void {
    Sanctum::actingAs(createUser());

    $response = $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'currentPassword' => 'password',
                'newPassword' => $password,
                'newPasswordConfirmation' => $confirmation,
            ],
        ])
        ->put(route('v1.identity.users.password.update'));

    $this->assertValidationErrors($response, [
        [
            'pointer' => '/data/attributes/newPassword',
            'detail' => $error,
        ],
    ]);
})->with([
    'empty' => ['', '', 'The new password field is required.'],
    'not match' => ['NewPassword123!', 'DifferentPassword123!', 'The new password field confirmation does not match.'],
    'too short' => ['NewPa1!', 'NewPa1!', 'The new password field must be at least 8 characters.'],
    'no uppercase' => ['newpassword123!', 'newpassword123!', 'The new password field must contain at least one uppercase and one lowercase letter.'],
    'no lowercase' => ['NEWPASSWORD123!', 'NEWPASSWORD123!', 'The new password field must contain at least one uppercase and one lowercase letter.'],
]);

it('can update the password', function (): void {
    $user = createUser([
        'password' => 'OldPassword123!',
    ]);

    Sanctum::actingAs($user);

    $this
        ->jsonApi()
        ->expects('users')
        ->withData([
            'type' => 'users',
            'attributes' => [
                'currentPassword' => 'OldPassword123!',
                'newPassword' => 'NewPassword123!',
                'newPasswordConfirmation' => 'NewPassword123!',
            ],
        ])
        ->put(route('v1.identity.users.password.update'))
        ->assertNoContent();

    $user->refresh();

    expect(Hash::check('NewPassword123!', $user->password))->toBeTrue()
        ->and(Hash::check('OldPassword123!', $user->password))->toBeFalse();
});
