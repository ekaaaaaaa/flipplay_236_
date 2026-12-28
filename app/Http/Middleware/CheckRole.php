<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Pemakaian di route:
     *   role:creator        -> hanya creator
     *   role:creator,user   -> salah satu dari keduanya
     *
     * WAJIB dijalankan SETELAH auth:api (pengguna harus dikenali dulu sebelum role-nya diperiksa).
     *
     *   401 Unauthorized -> belum login          (ditolak auth:api)
     *   403 Forbidden    -> sudah login, role tidak berhak (ditolak middleware ini)
     *
     * Role dibaca dari database (lewat model User), bukan dari isi token.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth('api')->user();

        if (!$user || !in_array($user->role, $roles, true)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
