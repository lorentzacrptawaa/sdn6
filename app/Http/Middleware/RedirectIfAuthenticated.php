<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards)
    {
        // Cek semua guard
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return redirect('/'); // redirect ke home biasa
            }
        }

        // Default guard
        if (Auth::check()) {
            return redirect('/'); // redirect ke home
        }

        return $next($request);
    }
}
