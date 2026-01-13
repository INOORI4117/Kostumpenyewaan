<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaksi extends Model
{
    use HasFactory;
    protected $table = 'transaksis';
    protected $fillable = [
        'pelanggan_id', 'tanggal_sewa', 'tanggal_jatuh_tempo', 'total_biaya', 'status', 'metode_pembayaran'
    ];
        protected $casts = [
        'tanggal_sewa'         => 'date',
        'tanggal_jatuh_tempo'  => 'date',
        'created_at'           => 'datetime',
        'updated_at'           => 'datetime',
    ];
    protected function casts(): array
    {
        return [
            'tanggal_sewa'        => 'date',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class);
    }
}
