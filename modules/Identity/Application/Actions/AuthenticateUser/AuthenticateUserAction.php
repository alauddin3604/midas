<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\AuthenticateUser;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Hashing\Hasher;
use Modules\Identity\Domain\Events\UserAuthenticated;
use Modules\Identity\Domain\Events\UserAuthenticationFailed;
use Modules\Identity\Domain\Exceptions\InvalidCredentials;
use Modules\Identity\Domain\Models\User;

final readonly class AuthenticateUserAction
{
    public function __construct(
        private Hasher $hasher,
        private Dispatcher $dispatcher,
    ) {}

    /**
     * @throws InvalidCredentials
     */
    public function execute(AuthenticateUserPayload $payload): string
    {
        $user = User::query()->where('email', $payload->email)->first();

        if ($user === null || ! $this->hasher->check($payload->password, $user->password)) {
            $this->dispatcher->dispatch(new UserAuthenticationFailed($payload->email));

            throw InvalidCredentials::provided();
        }

        $this->dispatcher->dispatch(new UserAuthenticated($user->id));

        return $user->id;
    }
}
