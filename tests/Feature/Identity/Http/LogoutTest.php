<?php

use Modules\Identity\Infrastructure\Database\Factories\UserFactory;

it('logs out a web user', function (): void {
    $user = UserFactory::new()->createOne();

    expect($user->tokens)->toBeEmpty('No token created');

    $this->actingAs($user, 'web')
        ->withSession(['marker' => 'before-logout'])
        ->withHeaders(['Origin' => config()->string('app.url')])
        ->deleteJson(route('v1.identity.sessions.destroy'))
        ->assertNoContent()
        ->assertSessionMissing('marker');

    $this->assertGuest('web');
});
