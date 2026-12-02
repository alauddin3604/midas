<?php

declare(strict_types=1);

namespace Modules\Identity\Domain\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

final readonly class PasswordUpdated implements ShouldDispatchAfterCommit
{
    public function __construct(
        public string $userId,
    ) {}
}
