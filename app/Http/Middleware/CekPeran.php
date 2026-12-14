<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekPeran
{
    public function handle(Request $request, Closure $next, $peran)
    {
        if (Auth::check() && Auth::user()->peran == $peran) {
            return $next($request);
        }

        abort(403, 'Akses ditolak');
    }
}