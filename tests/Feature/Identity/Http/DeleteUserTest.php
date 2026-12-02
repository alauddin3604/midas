<?php

declare(strict_types=1);

it('throws exception when deleting own ID', function (): void {
    $admin = actingAsAdmin();

    $response = $this->deleteJson(route('v1.identity.users.destroy', $admin));

    $response
        ->assertConflict()
        ->assertJson([
            'message' => 'You cannot delete your own account.',
        ]);
});

it('can delete user', function (): void {
    actingAsAdmin();
    $user = createUser();

    $response = $this->deleteJson(route('v1.identity.users.destroy', $user));

    $response->assertNoContent();

    $this->assertModelMissing($user);
});

it('cannot delete user when user does not exists', function (): void {
    actingAsAdmin();

    $response = $this->deleteJson(route('v1.identity.users.destroy', 99999));
    $response->assertNotFound();
    $response->assertJson([
        'message' => 'The requested URL or resource does not exist.',
    ]);
});
