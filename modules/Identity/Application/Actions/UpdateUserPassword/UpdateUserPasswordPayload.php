<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\UpdateUserPassword;

use Modules\Identity\Domain\ValueObjects\Password;

final readonly class UpdateUserPasswordPayload
{
    public function __construct(public Password $password) {}
}
