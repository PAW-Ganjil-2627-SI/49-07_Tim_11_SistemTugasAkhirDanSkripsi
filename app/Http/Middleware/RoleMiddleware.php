<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Cek apakah role user yang login termasuk role yang diizinkan.
     * Pemakaian di route: ->middleware('role:admin') atau 'role:admin,staff'
     * Role yang dipakai: admin | dosen | mahasiswa | staff
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Guest (belum login) -> arahkan ke halaman login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Login tetapi role tidak diizinkan -> 403
        if (! in_array($request->user()->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Anda tidak memiliki hak akses untuk aksi ini.'], Response::HTTP_FORBIDDEN);
            }

            abort(Response::HTTP_FORBIDDEN, 'Anda tidak memiliki hak akses untuk aksi ini.');
        }

        return $next($request);
    }
}
