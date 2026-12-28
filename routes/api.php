<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FlipPlay REST API  (prefix otomatis: /api)
|--------------------------------------------------------------------------
| Alamat akhir = /api + prefix group + alamat route
|
|  PUBLIC     : bisa diakses siapa saja, tanpa token
|  PROTECTED  : wajib token JWT              (middleware auth:api)   -> tanpa token = 401
|  CREATOR    : wajib token JWT + role creator (auth:api, role:creator) -> role lain = 403
*/

/* ===================== PUBLIC ===================== */

// Struktur sama seperti Gambar 3.5 modul: group prefix "auth" berisi route public (register, login)
// dan group auth:api di dalamnya untuk route protected (me, logout).
Route::prefix('auth')->group(function () {

    // PUBLIC
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    // PROTECTED (harus login)
    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Katalog media boleh dilihat siapa saja.
// ->parameters() dinyatakan eksplisit agar wildcard tetap {media} (bukan "medium").
Route::apiResource('media', MediaController::class)
    ->only(['index', 'show'])
    ->parameters(['media' => 'media']);

/* ===================== PROTECTED (harus login) ===================== */

Route::middleware('auth:api')->group(function () {

    // --- Semua pengguna yang login (user & creator) ---
    // (auth/me dan auth/logout sudah dilindungi di group prefix "auth" di atas)

    // Koleksi media pribadi (hanya boleh milik sendiri, dicek di controller -> 403)
    Route::get('/users/{user}/collection', [UserController::class, 'collection']);
    Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
    Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);

    // --- Khusus role creator (urutan middleware: auth:api dulu, baru role) ---
    Route::middleware('role:creator')->group(function () {

        // CREATOR STUDIO: CRUD konten (media) + upload thumbnail
        //   GET    /api/creator/media
        //   GET    /api/creator/media/{media}
        //   POST   /api/creator/media
        //   PATCH  /api/creator/media/{media}   (dengan file: POST + _method=PATCH)
        //   DELETE /api/creator/media/{media}
        Route::prefix('creator')->name('creator.')->group(function () {
            Route::apiResource('media', MediaController::class)
                ->parameters(['media' => 'media']);
        });

        // Manajemen pengguna (pendaftaran tetap lewat /api/auth/register, jadi tanpa "store")
        Route::apiResource('users', UserController::class)->except(['store']);
    });
});
