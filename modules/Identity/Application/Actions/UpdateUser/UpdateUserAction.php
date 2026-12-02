<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\UpdateUser;

use Modules\Identity\Domain\Exceptions\CannotModifyOwnAccount;
use Modules\Identity\Domain\Models\User;

final readonly class UpdateUserAction
{
    /**
     * @throws CannotModifyOwnAccount
     */
    public function execute(User $actor, User $user, UpdateUserPayload $payload): User
    {
        if ($actor->is($user) && $user->role !== $payload->role) {
            throw CannotModifyOwnAccount::roleChange();
        }

        $user->name = $payload->name;
        $user->email = $payload->email;
        $user->role = $payload->role;

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return $user;
    }
}
