<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Jika belum login, arahkan ke login
        if (! Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'Silakan login sebagai admin.');
        }

        // Pastikan user punya atribut role = 'admin' (sesuaikan jika pakai is_admin atau level)
        $user = Auth::user();

        // Sesuaikan kondisi role sesuai struktur users table-mu
        if (! isset($user->role) || $user->role !== 'admin') {
            // Bisa redirect ke home atau 403
            return redirect('/')->with('error', 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
