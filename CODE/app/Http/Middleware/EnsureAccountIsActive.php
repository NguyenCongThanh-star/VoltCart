<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * A locked account cannot keep using the site (R-23).
 *
 * LoginController refuses a locked account at login, but a member who is already
 * logged in (or has "remember me") when the administrator locks them would otherwise
 * keep their session. This middleware runs on every web request: if the current user
 * is locked, they are logged out on the spot and sent to the login page.
 *
 * Added to the "web" group in bootstrap/app.php, so it covers the shop, account and admin areas.
 */
class EnsureAccountIsActive
{
    public const MESSAGE = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ cửa hàng.';

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isLocked()) {
            return $next($request);
        }

        // Same steps as logging out: end the session and the form token, forget "remember me".
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // AJAX calls (cart, later chat) get JSON in the shape of CART_API.md.
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'code' => 'ACCOUNT_LOCKED',
                'message' => self::MESSAGE,
            ], 403);
        }

        return redirect()->route('login')->withErrors(['email' => self::MESSAGE]);
    }
}
