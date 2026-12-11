<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    public $timestamps = false;

    protected $fillable = [
        'kategori_id',
        'nama_barang',
        'harga',
        'harga_beli',
        'stok',
        'stok_minimal',
        'gambar',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'barang_id');
    }

    public function diskon(): HasMany
    {
        return $this->hasMany(Diskon::class, 'barang_id');
    }

    public function diskonAktif(): HasMany
    {
        return $this->hasMany(Diskon::class, 'barang_id')->where('status', 'aktif');
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'barang_id');
    }
}
