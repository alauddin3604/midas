<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Queries;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Identity\Domain\Models\User;

final readonly class FindUserByEmailQuery
{
    /**
     * @throws ModelNotFoundException No user found with that email.
     */
    public function fetch(string $email): User
    {
        return User::query()
            ->where('email', $email)
            ->firstOrFail();
    }
}
