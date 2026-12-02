<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\SendPasswordResetLink;

final readonly class SendPasswordResetLinkPayload
{
    public function __construct(public string $email) {}
}
