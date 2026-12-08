<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route(config('alur.jika_belum_login', 'login'));
        }

        if (! $user->hasRole(...$roles)) {
            abort(403, 'Role "' . $user->role . '" tidak punya akses ke fitur ini.');
        }

        return $next($request);
    }
}
