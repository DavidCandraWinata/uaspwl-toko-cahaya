<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\Diskon;
use Illuminate\Database\Seeder;

class UpgradeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Barang::where('harga_beli', 0)->get() as $b) {
            $b->update([
                'harga_beli' => (int) round($b->harga * 0.8),
                'stok_minimal' => 8,
            ]);
        }

        foreach (DetailPenjualan::where('harga_jual_saat_transaksi', 0)->get() as $d) {
            $b = Barang::find($d->barang_id);
            $d->update([
                'harga_jual_saat_transaksi' => $d->harga_satuan,
                'harga_beli_saat_transaksi' => $b ? $b->harga_beli : (int) round($d->harga_satuan * 0.8),
            ]);
        }

        if (Diskon::count() === 0) {
            $indomie = Barang::where('nama_barang', 'like', '%Indomie%')->first();
            if ($indomie) {
                Diskon::create([
                    'barang_id' => $indomie->id,
                    'nama_promo' => 'Grosir Indomie (Min 5)',
                    'tipe' => 'nominal',
                    'nilai_diskon' => 500,
                    'minimal_qty' => 5,
                    'status' => 'aktif',
                ]);
            }

            $beras = Barang::where('nama_barang', 'like', '%Beras%')->first();
            if ($beras) {
                Diskon::create([
                    'barang_id' => $beras->id,
                    'nama_promo' => 'Promo Hemat Beras 5%',
                    'tipe' => 'persen',
                    'nilai_diskon' => 5,
                    'minimal_qty' => 1,
                    'status' => 'aktif',
                ]);
            }
        }
    }
}
