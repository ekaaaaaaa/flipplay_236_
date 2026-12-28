<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * POST /api/auth/register  -> 201 Created
     * Role TIDAK dibaca dari request: pendaftar selalu berole "user" (default kolom di database).
     */
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,   // di-hash otomatis oleh cast 'hashed' pada model User
        ]);

        // refresh() supaya kolom "role" (nilai default dari database) ikut tampil di respons
        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $user->refresh(),
        ], 201);
    }

    /**
     * POST /api/auth/login  -> 200 + token | 401 jika email/password salah
     */
    public function login(LoginRequest $request)
    {
        $token = auth('api')->attempt($request->only('email', 'password'));

        if (!$token) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        return response()->json([
            'message'    => 'Login successfully',
            'user'       => auth('api')->user(),
            'token'      => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,   // detik
        ]);
    }

    /** GET /api/auth/me  (protected) */
    public function me()
    {
        return response()->json(['user' => auth('api')->user()], 200);
    }

    /**
     * POST /api/auth/logout  (protected)
     * Token dimasukkan ke blacklist, sehingga tidak bisa dipakai lagi (request berikutnya = 401).
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }
}
