<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

/** Role-Based Access Control (NFR-02): hanya users.role = 'admin' yang boleh lewat. */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            // Rute login dibuat modul 5.1.1; sebelum ada, balas 401.
            return Route::has('login')
                ? redirect()->guest(route('login'))
                : abort(401);
        }

        abort_unless($user->isAdmin(), 403, 'Admin access only.');

        return $next($request);
    }
}
