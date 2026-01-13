<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;  // ← tambah ini
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTransaksi extends Model
{
    use HasFactory;
    protected $table = 'detail_transaksis';
    protected $fillable = ['transaksi_id', 'kostum_id', 'jumlah', 'harga_subtotal'];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function kostum(): BelongsTo
    {
        return $this->belongsTo(Kostum::class, 'kostum_id');
    }
}