<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Cek apakah role user yang login termasuk role yang diizinkan.
     * Pemakaian di route: ->middleware('role:admin') atau 'role:admin,dosen'
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Guest (belum login) -> arahkan ke halaman login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Login tetapi role tidak diizinkan -> 403
        if (! in_array($request->user()->role, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses untuk aksi ini.');
        }

        return $next($request);
    }
}
