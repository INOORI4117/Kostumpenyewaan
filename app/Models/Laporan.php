<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;  // ← tambah ini

class Laporan extends Model
{
    use HasFactory;
    protected $table = 'laporans';
    protected $fillable = [
        'transaksi_id', 'pengambalian_id', 'pelanggan_id', 'kustom_id',
        'tanggal_sewa', 'tanggal_jatuh_tempo', 'tanggal_kembali',
        'total_biaya', 'denda_kerusakan', 'denda_keterlambatan', 'total_denda', 'total_pembayaran'
    ];
}