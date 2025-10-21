<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        $map = [
            'admin' => 'administrador',
            'evaluador' => 'evaluador', // por si lo usas en otros lugares
        ];

        $allowed = array_map(fn($r) => $map[$r] ?? $r, $roles);

        if (!in_array($user->role, $allowed)) {
            abort(403, 'Acceso no autorizado');
        }

        return $next($request);
    }
}

