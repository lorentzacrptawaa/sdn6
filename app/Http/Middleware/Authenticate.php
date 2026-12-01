<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    // Override redirectTo agar mengarahkan ke route login bila belum auth
    protected function redirectTo(Request $request): ?string
    {
        // Jika request AJAX atau API, kita kembalikan null (biar middleware default tangani)
        if (! $request->expectsJson()) {
            return route('login'); // pastikan route('login') ada
        }

        return null;
    }
}
