<?php

namespace App\Auth;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (! $user) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Token tidak valid atau belum login.',
                ], 401);
            }

            return redirect()->route(config('alur.jika_belum_login', 'login'));
        }

        if (! $user->hasRole(...$roles)) {
            $message = 'Role "'.$user->role.'" tidak punya akses ke fitur ini.';

            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                ], 403);
            }

            abort(403, $message);
        }

        return $next($request);
    }
}
