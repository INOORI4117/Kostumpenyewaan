<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;  // ← tambah ini
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kostum extends Model
{
    use HasFactory;
    protected $table = 'kostums';
    protected $fillable = [
        'nama_kostum', 'kategori_kostum', 'ukuran', 'harga_sewa', 'stok', 'kondisi', 'foto'
    ];

    protected $casts = [
        'ukuran' => 'string', 
        'harga_sewa' => 'integer',
        'stok' => 'integer',
    ];

    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'kustom_id');
    }
}