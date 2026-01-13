<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalians';

    protected $fillable = [
        'transaksi_id',
        'tanggal_kembali',
        'kondisi_kembali',
        'keterlambatan_hari',
        'jenis_kerusakan',
        'denda_kerusakan',
        'denda_keterlambatan',
        'total_denda',
    ];

    protected $casts = [
        'tanggal_kembali' => 'date',
        'denda_kerusakan' => 'decimal:2',
        'denda_keterlambatan' => 'decimal:2',
        'total_denda' => 'decimal:2',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }
}