<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRol
{
    public function handle(Request $request, Closure $next, string $rol)
    {
        if (Auth::user()->rol !== $rol) {
            return redirect('/horario');
        }

        return $next($request);
    }
}