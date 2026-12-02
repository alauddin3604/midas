<?php

declare(strict_types=1);

namespace Modules\Identity\Domain\Exceptions;

use DomainException;

final class InvalidPasswordResetToken extends DomainException
{
    public static function provided(): self
    {
        return new self('This password reset link is invalid or has expired.');
    }
}
