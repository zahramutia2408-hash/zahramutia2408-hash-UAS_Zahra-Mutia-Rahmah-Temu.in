<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // CEK ROLE

    // Mengizinkan request hanya jika role akun yang login sama dengan role yang diminta route
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Belum login atau role tidak cocok = akses ditolak
        if (!$request->user() || $request->user()->role !== $role) {
            abort(403, 'Halaman ini khusus untuk ' . $role . '.');
        }

        return $next($request);
    }
}