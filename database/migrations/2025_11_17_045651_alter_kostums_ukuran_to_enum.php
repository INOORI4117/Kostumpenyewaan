<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kostums', function (Blueprint $table) {
            // Ubah jadi string biasa (bisa S, M, L, XL, XXL, atau custom)
            $table->string('ukuran', 10)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('kostums', function (Blueprint $table) {
            // Kembali ke tipe lama (misal decimal atau apa pun sebelumnya)
            $table->string('ukuran', 10)->nullable(false)->change();
        });
    }
};
