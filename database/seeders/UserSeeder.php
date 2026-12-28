<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Role tidak diisi: otomatis "user" (default kolom). Password di-hash oleh cast pada model.
        $aira = User::create(['name' => 'Aira', 'email' => 'aira@email.com', 'password' => '12345678']);
        User::create(['name' => 'Budi', 'email' => 'budi@email.com', 'password' => '12345678']);

        // Koleksi awal Aira: Violet Evergarden (2), Your Lie in April (3), Crash Landing on You (6).
        // MediaSeeder harus dijalankan lebih dulu (lihat DatabaseSeeder).
        $aira->media()->attach([2, 3, 6]);
    }
}
