<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

/**
 * Pengguna FlipPlay beserta koleksi media pribadinya.
 *
 * Modul 5: extends Authenticatable + implements JWTSubject supaya bisa dipakai
 * untuk login dan pembuatan token JWT. Punya role: "user" (default) atau "creator".
 */
class User extends Authenticatable implements JWTSubject
{
    /**
     * "role" SENGAJA tidak ada di $fillable. Kalau ada, orang bisa mendaftar dengan
     * {"role": "creator"} lalu langsung menjadi creator. Role "creator" hanya diberikan lewat seeder.
     */
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',   // otomatis di-hash saat disimpan
        ];
    }

    /** Helper: apakah pengguna ini creator? */
    public function isCreator(): bool
    {
        return $this->role === 'creator';
    }

    /**
     * Relasi many-to-many: satu User bisa mengoleksi banyak Media.
     * Dipanggil dengan $user->media() / $user->media.
     */
    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'media_user', 'user_id', 'media_id')
            ->withTimestamps();
    }

    /* ---------------- JWTSubject ---------------- */

    /** Nilai yang disimpan pada klaim "sub" di dalam token. */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /** Klaim tambahan di token (kosong: role dibaca dari database, bukan dari token). */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
