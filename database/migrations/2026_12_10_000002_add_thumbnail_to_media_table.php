<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 5: thumbnail media. Database hanya menyimpan PATH file (misal "thumbnails/abc.jpg"),
// file aslinya ada di storage/app/public/thumbnails.

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->string('thumbnail')->nullable()->after('creator');
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn('thumbnail');
        });
    }
};
