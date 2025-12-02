<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureWarehouse
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        // Only allow users with role 'warehouse' to perform warehouse actions
        if (! $user || $user->role !== 'warehouse') {
            abort(403, __('messages.warehouse_access_required'));
        }
        return $next($request);
    }
}
