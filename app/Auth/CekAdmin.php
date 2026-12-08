<?php

namespace App\Auth;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Akses ditolak. Hanya admin yang diizinkan.',
                ], 403);
            }

            abort(403, 'Akses ditolak. Hanya admin yang dapat mengakses halaman atau melakukan aksi ini.');
        }

        return $next($request);
    }
}
