<?php

namespace App\Http\Middleware;

use Closure;

class AdminOnly
{
    public function handle($request, Closure $next)
    {
        if (!session('admin')) {
            return redirect('/login')->with('error', 'Harus login sebagai admin!');
        }

        return $next($request);
    }
}
