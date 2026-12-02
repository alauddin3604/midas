<?php

use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

it('cannot update the password if user is not authenticated', function (): void {
    $response = $this->putJson(route('v1.identity.password.update'), [
        'password' => 'NewPassword123!',
    ]);

    $response->assertUnauthorized();
});

it('rejects invalid passwords', function (mixed $password, mixed $confirmation, string $error): void {
    Sanctum::actingAs(createUser());

    $this
        ->putJson(route('v1.identity.password.update'), [
            'current_password' => 'password',
            'new_password' => $password,
            'new_password_confirmation' => $confirmation,
        ])
            ->assertUnprocessable()
            ->assertInvalid([
                'new_password' => [$error],
            ]);
})->with([
    'empty' => ['', '', 'The new password field is required.'],
    'array' => [['NewPassword123!'], 'NewPassword123!', 'The new password field must be a string.'],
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

    $response = $this->putJson(route('v1.identity.password.update'), [
        'current_password' => 'OldPassword123!',
        'new_password' => 'NewPassword123!',
        'new_password_confirmation' => 'NewPassword123!',
    ]);

    $response->assertNoContent();

    $user->refresh();

    expect(Hash::check('NewPassword123!', $user->password))->toBeTrue()
        ->and(Hash::check('OldPassword123!', $user->password))->toBeFalse();
});
