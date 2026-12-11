<?php

namespace App\Models;

use Carbon\Carbon;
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
        'tanggal_expired',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_expired' => 'date',
        ];
    }

    public function statusExpired(): ?string
    {
        if (! $this->tanggal_expired) {
            return null;
        }

        $today = Carbon::today();
        if ($this->tanggal_expired->lt($today)) {
            return 'expired';
        }

        if ($this->tanggal_expired->lte($today->copy()->addDays(30))) {
            return 'hampir_expired';
        }

        return 'aman';
    }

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
