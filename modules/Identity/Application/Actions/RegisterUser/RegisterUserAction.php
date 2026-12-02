<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\RegisterUser;

use Illuminate\Contracts\Events\Dispatcher;
use Modules\Identity\Domain\Events\UserRegistered;
use Modules\Identity\Domain\Models\User;

final readonly class RegisterUserAction
{
    public function __construct(private readonly Dispatcher $dispatcher) {}

    public function execute(RegisterUserPayload $payload): User
    {
        $user = User::query()->forceCreate($payload->toArray());

        $this->dispatcher->dispatch(new UserRegistered($user->id, $user->email, $user->role->value));

        return $user;
    }
}
