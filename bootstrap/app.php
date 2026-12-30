<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\CurrentDivisionMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;

use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Mailer\Exception\TransportException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        channels: __DIR__ . '/../routes/channels.php',
        web: __DIR__ . '/../routes/web.php',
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
            // вычисляем HTTP-статус исключения
            $status = match (true) {
                $e instanceof HttpExceptionInterface => $e->getStatusCode(),
                $e instanceof AuthorizationException => 403,
                default                              => null,
            };


            // Логирование ошибки 403
            if (config('app.env') === 'local' and $status === 403) {
                $original = $e->getPrevious() ?? $e;

                $source = match (true) {
                    $original instanceof AuthorizationException => 'policy/gate',
                    $original !== $e                            => 'abort()/HttpException',
                    default                                     => 'abort(403)',
                };

                logger()->debug('403 Forbidden', [
                    'source'      => $source,
                    'exception'   => $original::class,
                    'message'     => $original->getMessage(),
                    'thrown_at'   => $original->getFile() . ':' . $original->getLine(),
                    'trace'       => array_slice($original->getTrace(), 0, 15),
                    'url'         => $request->method() . ' ' . $request->fullUrl(),
                    'user_id'     => $request->user()?->id,
                ]);
            }

            // Уведомление при удалении родительской модели
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                logger()->warning('403', [
                    'message' => $e->getMessage(),
                    'sql' => $e->getSql()
                ]);

                return redirect()->back()->with('error', 'Невозможно удалить запись: на неё ссылаются другие записи.');
            }

            if (config('app.env') === 'production') {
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
            }

            return null;
        });
        // Пишем ошибки почты в отдельный лог
        $exceptions->report(function (TransportException $e) {
            Log::channel('mail_errors')->error($e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        });
    })->create();
