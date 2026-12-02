<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Modules\Identity\Application\Actions\UpdateUserPassword\UpdateUserPasswordAction;
use Modules\Identity\Domain\Models\User;
use Modules\Identity\Infrastructure\Http\Requests\UpdateUserPasswordRequest;
use Modules\Shared\Infrastructure\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

final class UpdatePasswordController extends Controller
{
    public function __invoke(
        #[CurrentUser]
        User $user,
        UpdateUserPasswordRequest $request,
        UpdateUserPasswordAction $action,
    ): Response {
        $action->execute($user, $request->toPayload());

        return $this->response->noContent();
    }
}
