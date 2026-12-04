<?php

use Modules\Identity\Domain\Models\User;

it('logs out a web user', function (): void {
    $user = User::factory()->createOne();

    expect($user->tokens)->toBeEmpty('No token created');

    $this->actingAs($user, 'web')
        ->withSession(['marker' => 'before-logout'])
        ->withHeaders(['Origin' => config()->string('app.url')])
        ->deleteJson(route('v1.identity.sessions.destroy'))
        ->assertNoContent()
        ->assertSessionMissing('marker');

    $this->assertGuest('web');
});
