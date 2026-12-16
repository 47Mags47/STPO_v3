<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\CurrentDivisionMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;

use Symfony\Component\HttpKernel\Exception\HttpException;

use Inertia\Inertia;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        channels: __DIR__ . '/../routes/channels.php',
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            HandleInertiaRequests::class
        ]);

        $middleware->alias([
            'current.division' => CurrentDivisionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, $request) {
            // Логирование ошибки 403
            if (config('app.env') === 'local') {
                logger()->debug('403', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTrace()
                ]);
            }

            // Вызов кастомной страницы ошибок (Авторизация и http)
            if (
                $e instanceof AuthorizationException ||
                ($e instanceof HttpException)
            ) {
                return Inertia::render('httpError/index', [
                    'statusCode' => $e->getStatusCode(),
                    'message'    => $e->getMessage()
                ])
                    ->toResponse($request)
                    ->setStatusCode($e->getStatusCode());
            }

            // Вызов исключения при удалении родительской модели
            if (str_contains($e->getMessage(), '1451') || str_contains($e->getMessage(), 'Cannot delete or update a parent row')) {
                logger()->error('403', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTrace()
                ]);

                abort(500);
            }

            return null;
        });
    })->create();
