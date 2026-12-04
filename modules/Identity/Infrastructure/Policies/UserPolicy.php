<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Policies;

use Illuminate\Auth\Access\Response;
use Modules\Identity\Domain\Models\User;
use Modules\Shared\Domain\Enums\Permission;

final class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->role->grants(Permission::ManageUsers);
    }

    public function create(User $actor): bool
    {
        return $actor->role->grants(Permission::ManageUsers);
    }

    public function update(User $actor, User $target): Response
    {
        return $actor->role->grants(Permission::ManageUsers) || $actor->is($target)
            ? Response::allow()
            : Response::deny('You do not have permission to update this resource.');
    }
}
