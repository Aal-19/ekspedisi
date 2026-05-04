<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $roles, string ...$extraRoles)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $allRoles = array_merge([$roles], $extraRoles);
        $allowedRoles = array_filter(array_map('trim', $allRoles));

        if (! in_array($user->role, $allowedRoles, true)) {
            abort(403, "Unauthorized action. role={$user->role} allowed=" . implode('|', $allowedRoles));
        }

        return $next($request);
    }
}
