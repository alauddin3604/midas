<?php

declare(strict_types=1);

namespace Interface\Identity\Api\V1\Controllers;

use Application\Identity\Actions\AuthenticateUserAction;
use Application\Identity\Exceptions\InvalidCredentials;
use Illuminate\Auth\AuthManager;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Interface\Identity\Api\V1\Requests\LoginRequest;
use Symfony\Component\HttpFoundation\Response;

final class LoginController
{
    public function __invoke(
        LoginRequest $request,
        AuthManager $auth,
        Dispatcher $events,
        AuthenticateUserAction $action,
    ): Response {
        try {
            $user = $action->execute($request->payload());
        } catch (InvalidCredentials $exception) {
            throw ValidationException::withMessages(['email' => [$exception->getMessage()]]);
        }

        if ($request->hasSession()) {
            $auth->guard('web')->login($user);
            $request->session()->regenerate();

            return new Response(status: Response::HTTP_NO_CONTENT);
        }

        $token = $user->createToken(Str::limit($request->userAgent() ?? $user->email, 255, ''));

        $events->dispatch(new Login('sanctum', $user, false));

        return new JsonResponse([
            'data' => [
                'token' => $token->plainTextToken,
            ],
        ]);
    }
}
