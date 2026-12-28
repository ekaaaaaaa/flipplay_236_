<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun creator dibuat lewat seeder, BUKAN lewat register.
 * "role" tidak ada di $fillable, jadi diisi dengan forceFill().
 *
 *   email    : creator@flipplay.com
 *   password : creator123
 */
class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        $creator = User::firstOrNew(['email' => 'creator@flipplay.com']);

        $creator->forceFill([
            'name'     => 'FlipPlay Creator',
            'password' => 'creator123',   // di-hash otomatis oleh cast 'hashed'
            'role'     => 'creator',
        ])->save();
    }
}
