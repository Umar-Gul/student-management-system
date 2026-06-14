<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): mixed
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        // Eager load role relationship fresh
        $user = auth()->user()->load('role');

        if ($user->role?->slug !== $role) {
            abort(403, 'Unauthorized — you do not have access to this page.');
        }

        return $next($request);
    }
}