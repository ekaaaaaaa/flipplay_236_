<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 5: pengguna sekarang bisa login (password) dan punya role (user | creator).

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // nullable hanya agar baris lama (dari Modul 4) tidak membuat migrasi gagal
            $table->string('password')->nullable()->after('email');

            // setiap pendaftar otomatis berole "user"; "creator" hanya dibuat lewat seeder
            $table->string('role')->default('user')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['password', 'role']);
        });
    }
};
