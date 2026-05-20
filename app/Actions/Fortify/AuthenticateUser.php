<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;

class AuthenticateUser
{
    /**
     * Authenticate a user and enforce business rules.
     *
     * Checks performed in order:
     *   1. User exists by email
     *   2. Account is active (activo = true)
     *   3. Password is correct
     *   4. Concurrent session limit (max 3 devices)
     */
    public function authenticate(Request $request): ?User
    {
        /** @var User|null $user */
        $user = User::where('email', $request->input(Fortify::username()))->first();

        // Unknown user — return null so Fortify shows the generic "credentials" error
        if (! $user) {
            return null;
        }

        // Account is disabled
        if (! $user->activo) {
            throw ValidationException::withMessages([
                'cuenta' => __('Tu cuenta está desactivada. Contacta con el administrador del centro.'),
            ]);
        }

        // Wrong password — return null (generic error)
        if (! Hash::check($request->input('password'), $user->password)) {
            return null;
        }

        // Concurrent session limit: max 3 active sessions per user
        $activeSessions = DB::table('sessions')
            ->where('user_id', $user->id)
            ->count();

        if ($activeSessions >= 3) {
            throw ValidationException::withMessages([
                'cuenta' => __('Has alcanzado el límite de 3 sesiones activas simultáneas. Cierra sesión en otro dispositivo e inténtalo de nuevo.'),
            ]);
        }

        return $user;
    }
}
