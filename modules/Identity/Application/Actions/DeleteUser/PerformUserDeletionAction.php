<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\DeleteUser;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Database\DatabaseManager;
use Modules\Identity\Domain\Events\UserDeleted;
use Modules\Identity\Domain\Models\User;

final readonly class PerformUserDeletionAction
{
    public function __construct(
        private DatabaseManager $database,
        private Dispatcher $dispatcher,
    ) {}

    public function execute(User $user, ?string $actorId = null): void
    {
        $this->database->transaction(function () use ($user, $actorId): void {
            $user->tokens()->delete();
            $user->delete();

            $this->dispatcher->dispatch(new UserDeleted($user->id, $user->email, $actorId));
        });
    }
}
