<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermiso
{
    public function handle(Request $request, Closure $next, string $permiso)
    {
        if (!Auth::user()->tienePermiso($permiso)) {
            return redirect('/horario');
        }

        return $next($request);
    }
}