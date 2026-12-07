<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Listeners;

use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Identity\Application\Contracts\WelcomeNotifier;
use Modules\Identity\Domain\Events\UserRegistered;

final class SendWelcomeAboardNotification implements ShouldQueue, ShouldHandleEventsAfterCommit
{
    public function __construct(
        private readonly WelcomeNotifier $notifier,
    ) {}

    /**
     * Handle the event.
     */
    public function handle(UserRegistered $event): void
    {
        $this->notifier->welcome($event->userId);
    }
}
