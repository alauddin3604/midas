<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\SendPasswordResetLink;

use Illuminate\Contracts\Auth\PasswordBroker;
use Illuminate\Contracts\Events\Dispatcher;
use Modules\Identity\Domain\Events\PasswordResetLinkRequested;

final readonly class SendPasswordResetLinkAction
{
    public function __construct(
        private PasswordBroker $broker,
        private Dispatcher $dispatcher,
    ) {}

    /**
     * Never reveals whether the email belongs to an account.
     */
    public function execute(SendPasswordResetLinkPayload $payload): void
    {
        $this->broker->sendResetLink(['email' => $payload->email]);

        $this->dispatcher->dispatch(new PasswordResetLinkRequested($payload->email));
    }
}
