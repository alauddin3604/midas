<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Contracts;

interface WelcomeNotifier
{
    public function welcome(string $userId): void;
}
