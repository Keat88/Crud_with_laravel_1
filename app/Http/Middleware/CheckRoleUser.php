<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();
        if (!$user || $user->role != $role) {
            if ($request->expectsJson()) {
                abort(403, 'Unauthorized action.');
            }
            return redirect()->route('auth.login');
        }
        // if (!Auth::user() || Auth::user()->role !== $role) {
        //     return redirect()->route('auth.login');
        // }
        return $next($request);
    }
}
