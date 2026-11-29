<?php

declare(strict_types=1);

namespace Interface\Identity\Api\V1\Controllers;

use Application\Identity\Actions\AuthenticateUserAction;
use Application\Identity\Exceptions\InvalidCredentials;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Interface\Identity\Api\V1\Requests\LoginRequest;
use Interface\Shared\Api\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

final class LoginController extends Controller
{
    public function __invoke(
        LoginRequest $request,
        Dispatcher $events,
        AuthenticateUserAction $action,
    ): Response {
        try {
            $user = $action->execute($request->payload());
        } catch (InvalidCredentials $exception) {
            throw ValidationException::withMessages(['email' => [$exception->getMessage()]]);
        }

        if ($request->hasSession()) {
            $this->auth->guard('web')->login($user);
            $request->session()->regenerate();

            return $this->response->noContent();
        }

        $token = $user->createToken(Str::limit($request->userAgent() ?? $user->email, 255, ''));

        $events->dispatch(new Login('sanctum', $user, false));

        return $this->response->json([
            'data' => [
                'token' => $token->plainTextToken,
            ],
        ]);
    }
}
