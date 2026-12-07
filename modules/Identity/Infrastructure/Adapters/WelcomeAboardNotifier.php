<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Adapters;

use Modules\Identity\Application\Contracts\WelcomeNotifier;
use Modules\Identity\Domain\Models\User;
use Modules\Identity\Infrastructure\Notifications\WelcomeAboard;
use Override;

final class WelcomeAboardNotifier implements WelcomeNotifier
{
    #[Override]
    public function welcome(string $userId): void
    {
        $user = User::query()->find($userId);

        if (! $user) {
            return;
        }

        $user->notify(new WelcomeAboard);
    }
}
