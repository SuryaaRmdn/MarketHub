<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Membatasi route berdasarkan role: ->middleware(Role::class.':seller') */
class Role
{
    public function handle(Request $request, Closure $next, string $role)
    {
        abort_unless($request->user()?->role === $role, 403, 'Anda tidak memiliki akses.');

        return $next($request);
    }
}
