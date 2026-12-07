<?php

declare(strict_types=1);

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use LaravelJsonApi\Core\Exceptions\JsonApiException;
use LaravelJsonApi\Exceptions\ExceptionParser;
use Modules\Identity\Infrastructure\Console\DeleteUserCommand;
use Modules\Identity\Infrastructure\Http\IdentityExceptions;
use Modules\Shared\Infrastructure\Http\Utils\JsonApiErrorResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        health: '/up',
        then: function (): void {
            foreach (glob(base_path('src/Interface/*/Api/V1/routes.php')) ?: [] as $file) {
                Route::middleware(['api', 'auth:sanctum'])
                    ->prefix('v1')
                    ->name('v1.')
                    ->group($file);
            }
        },
    )
    ->withCommands([
        DeleteUserCommand::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        $middleware->redirectGuestsTo(fn (): null => null);
    })
    ->withEvents([
        __DIR__.'/../modules/*/Application/Listeners',
    ])
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (): bool => true);

        $exceptions->dontReport([
            DomainException::class,
            JsonApiException::class,
        ]);

        IdentityExceptions::register($exceptions);

        $exceptions->render(function (NotFoundHttpException $e, Request $request): ?Responsable {
            if (! str_contains((string) $request->header('Accept'), 'application/vnd.api+json')) {
                return null;
            }

            $detail = $e->getPrevious() instanceof ModelNotFoundException
                ? 'The requested resource does not exist.'
                : 'The specified URL or resource does not exist.';

            return JsonApiErrorResponse::make(404, 'Not Found', $detail);
        });

        $exceptions->render(ExceptionParser::renderer());

        $exceptions->render(function (ValidationException $e): JsonResponse {
            return new JsonResponse([
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], $e->status);
        });

        $exceptions->render(function (HttpExceptionInterface $e): ?JsonResponse {
            if ($e->getStatusCode() >= Response::HTTP_INTERNAL_SERVER_ERROR) {
                return null;
            }

            $message = match (true) {
                $e instanceof NotFoundHttpException => 'The requested URL or resource does not exist.',
                $e->getMessage() !== '' => $e->getMessage(),
                isset(Response::$statusTexts[$e->getStatusCode()]) => Response::$statusTexts[$e->getStatusCode()],
                default => 'Error.',
            };

            return new JsonResponse(
                data: ['message' => $message],
                status: $e->getStatusCode(),
                headers: [...$e->getHeaders(), 'Content-Type' => 'application/problem+json'],
            );
        });

        $exceptions->render(function (Throwable $e, Request $request): ?JsonResponse {
            if (config()->boolean('app.debug')) {
                return null;
            }

            return new JsonResponse([
                'message' => 'Unexpected exception occured.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR, [
                'Content-Type' => 'application/problem+json',
            ]);
        });
    })
    ->create();
