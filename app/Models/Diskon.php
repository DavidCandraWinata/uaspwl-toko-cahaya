<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diskon extends Model
{
    use HasFactory;

    protected $table = 'diskon';

    public $timestamps = false;

    protected $fillable = [
        'barang_id',
        'nama_promo',
        'tipe',
        'nilai_diskon',
        'minimal_qty',
        'status',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    /**
     * Hitung nominal potongan per 1 unit barang jika memenuhi minimal_qty.
     */
    public function hitungPotonganPerUnit(int $hargaSatuan, int $qty): int
    {
        if ($this->status !== 'aktif' || $qty < $this->minimal_qty) {
            return 0;
        }

        if ($this->tipe === 'persen') {
            return (int) round($hargaSatuan * ($this->nilai_diskon / 100));
        }

        return min($hargaSatuan, (int) $this->nilai_diskon);
    }
}
