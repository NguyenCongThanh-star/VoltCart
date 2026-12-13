<?php

use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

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

        // Check "admin" before route model binding: otherwise a member asking for /admin/orders/999
        // gets 404 for a missing id and 403 for a real one, and can find out which ids exist.
        $middleware->prependToPriorityList(SubstituteBindings::class, EnsureUserIsAdmin::class);

        // Behind a hosting proxy (Railway): TRUSTED_PROXIES=* trusts the proxy that forwards the request,
        // so URLs use https and request limits see the visitor's IP. Not set locally, where there is no
        // proxy and trusting X-Forwarded-For would let anyone fake their IP.
        if (is_string($proxies = env('TRUSTED_PROXIES')) && $proxies !== '') {
            $middleware->trustProxies(at: $proxies === '*' ? '*' : explode(',', $proxies));
        }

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
