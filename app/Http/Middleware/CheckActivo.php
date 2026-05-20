<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckActivo
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !Auth::user()->activo) {
            Auth::logout();
            return redirect('/login')->withErrors([
                'email' => 'Tu cuenta está desactivada. Contacta con el administrador.'
            ]);
        }

        return $next($request);
    }
}