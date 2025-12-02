<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     * Usage: middleware should be referenced with parameter like "App\\Http\\Middleware\\EnsureUserRole:admin"
     * or via alias if registered.
     */
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($role && $user->role !== $role) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
