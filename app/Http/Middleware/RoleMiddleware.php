<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        
        if ($user->role?->slug !== $role) {
            // Redirect based on actual role if they try to access unauthorized area
            if ($user->role?->slug === 'admin') {
                return redirect('/admin/dashboard');
            } elseif ($user->role?->slug === 'developer') {
                return redirect('/developer/dashboard');
            } else {
                return redirect('/client/dashboard');
            }
        }

        return $next($request);
    }
}
