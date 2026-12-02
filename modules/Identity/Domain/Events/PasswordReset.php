<?php

declare(strict_types=1);

namespace Modules\Identity\Domain\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

final readonly class PasswordReset implements ShouldDispatchAfterCommit
{
    public function __construct(
        public string $userId,
    ) {}
}
