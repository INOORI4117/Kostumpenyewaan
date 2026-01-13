<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksis')->onDelete('cascade');
            $table->foreignId('pengambalian_id')->nullable()->constrained('pengembalians')->onDelete('cascade');
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('cascade');
            $table->foreignId('kustom_id')->constrained('kostums')->onDelete('cascade');
            $table->date('tanggal_sewa');
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_kembali')->nullable();
            $table->decimal('total_biaya', 12, 2);
            $table->decimal('denda_kerusakan', 12, 2)->default(0);
            $table->decimal('denda_keterlambatan', 12, 2)->default(0);
            $table->decimal('total_denda', 12, 2)->default(0);
            $table->decimal('total_pembayaran', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
