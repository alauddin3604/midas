<?php

declare(strict_types=1);

use Illuminate\Support\Str;

it('throws exception when deleting own ID', function (): void {
    $admin = actingAsAdmin();

    $this
        ->jsonApi()
        ->expects('users')
        ->delete(route('v1.identity.users.destroy', $admin))
        ->assertError(409, [
            'detail' => 'You cannot delete your own account.',
            'status' => '409',
            'title' => 'Conflict',
        ]);

    $this->assertModelExists($admin);
});

it('can delete user', function (): void {
    actingAsAdmin();
    $user = createUser();

    $this
        ->jsonApi()
        ->expects('users')
        ->delete(route('v1.identity.users.destroy', $user))
        ->assertNoContent();

    $this->assertModelMissing($user);
});

it('cannot delete user when user does not exists', function (): void {
    actingAsAdmin();

    $this
        ->jsonApi()
        ->expects('users')
        ->delete(route('v1.identity.users.destroy', (string) Str::uuid()))
        ->assertError(404, [
            'detail' => 'The requested resource does not exist.',
            'status' => '404',
            'title' => 'Not Found',
        ]);
});
