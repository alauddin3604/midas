<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\DeleteUser;

use Modules\Identity\Domain\Exceptions\CannotModifyOwnAccount;
use Modules\Identity\Domain\Models\User;

final readonly class DeleteUserAction
{
    public function __construct(
        private PerformUserDeletionAction $performUserDeletion,
    ) {}

    /**
     * @throws CannotModifyOwnAccount
     */
    public function execute(User $actor, User $user): void
    {
        if ($actor->is($user)) {
            throw CannotModifyOwnAccount::deletion();
        }

        $this->performUserDeletion->execute($user, $actor->id);
    }
}
