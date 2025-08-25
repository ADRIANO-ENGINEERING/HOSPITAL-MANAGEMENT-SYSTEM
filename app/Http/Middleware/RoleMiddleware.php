<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Allow Super Admin for all routes
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Check if user has a role and role slug is in allowed roles
        if ($user->role && in_array($user->role->slug, $roles)) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
