<?php

use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Short names that can be used in route files, e.g. ->middleware('admin').
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);

        // Every web request: log out a user whose account was locked meanwhile (R-23).
        $middleware->web(append: [
            EnsureAccountIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // "throttle" middleware: same JSON shape as the cart API (CART_API.md), in Vietnamese.
        // A normal page gets resources/views/errors/429.blade.php instead.
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if (! $request->expectsJson()) {
                return null;
            }

            return response()->json([
                'ok' => false,
                'code' => 'TOO_MANY_REQUESTS',
                'message' => 'Bạn thao tác quá nhanh. Vui lòng thử lại sau '.($e->getHeaders()['Retry-After'] ?? 60).' giây.',
            ], 429, $e->getHeaders());
        });
    })->create();
