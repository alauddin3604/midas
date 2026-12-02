<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use LaravelJsonApi\Core\Responses\DataResponse;
use Modules\Identity\Application\Actions\AuthenticateUser\AuthenticateUserAction;
use Modules\Identity\Domain\Exceptions\InvalidCredentials;
use Modules\Identity\Domain\Models\User;
use Modules\Identity\Infrastructure\Http\Requests\AuthenticateUserRequest;
use Modules\Identity\Infrastructure\JsonApi\Sessions\AuthSession;
use Modules\Shared\Infrastructure\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

final class SessionController extends Controller
{
    public function store(
        AuthenticateUserRequest $request,
        AuthenticateUserAction $action,
    ): Response {
        try {
            $userId = $action->execute($request->payload());
        } catch (InvalidCredentials $exception) {
            throw ValidationException::withMessages(['data.attributes.email' => [$exception->getMessage()]]);
        }

        $this->auth->loginUsingId($userId);
        $request->session()->regenerate();

        $session = new AuthSession(
            $request->session()->getId(),
            $userId,
        );

        return DataResponse::make($session)
            ->withServer('v1')
            ->didCreate()
            ->toResponse($request);
    }

    public function destroy(Request $request, #[CurrentUser] User $user): Response
    {
        $this->auth->guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->response->noContent();
    }
}
