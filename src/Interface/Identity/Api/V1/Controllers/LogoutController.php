<?php

declare(strict_types=1);

namespace Interface\Identity\Api\V1\Controllers;

use Application\Identity\Actions\DeleteAccessTokenAction;
use Domain\Identity\Models\User;
use Illuminate\Auth\AuthManager;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

final class LogoutController
{
    public function __invoke(
        #[CurrentUser]
        User $user,
        Request $request,
        AuthManager $auth,
        ResponseFactory $response,
        DeleteAccessTokenAction $action,
    ): Response {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $action->execute($token);

            return $response->noContent();
        }

        $auth->guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return $response->noContent();
    }
}
