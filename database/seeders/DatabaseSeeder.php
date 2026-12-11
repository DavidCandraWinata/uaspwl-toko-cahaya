<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\Kategori;
use App\Models\Penjualan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Default (Admin & Kasir)
        $admin = User::create([
            'name' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $kasir1 = User::create([
            'name' => 'kasir1',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
        ]);

        $kasir2 = User::create([
            'name' => 'kasir2',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
        ]);

        // 2. Kategori Barang
        $sembako = Kategori::create([
            'nama_kategori' => 'Sembako',
            'ikon' => 'fa-solid fa-basket-shopping',
        ]);

        $atk = Kategori::create([
            'nama_kategori' => 'ATK',
            'ikon' => 'fa-solid fa-pen-ruler',
        ]);

        $galon = Kategori::create([
            'nama_kategori' => 'Galon',
            'ikon' => 'fa-solid fa-bottle-water',
        ]);

        $masak = Kategori::create([
            'nama_kategori' => 'Peralatan Masak',
            'ikon' => 'fa-solid fa-kitchen-set',
        ]);

        // 3. Data Barang Dummy
        $barangList = [
            // Sembako
            ['kategori_id' => $sembako->id, 'nama_barang' => 'Beras 5kg', 'harga' => 68000, 'stok' => 25],
            ['kategori_id' => $sembako->id, 'nama_barang' => 'Minyak Goreng 1L', 'harga' => 19000, 'stok' => 30],
            ['kategori_id' => $sembako->id, 'nama_barang' => 'Gula Pasir 1kg', 'harga' => 17000, 'stok' => 40],
            ['kategori_id' => $sembako->id, 'nama_barang' => 'Indomie Goreng', 'harga' => 3500, 'stok' => 80],
            ['kategori_id' => $sembako->id, 'nama_barang' => 'Telur Ayam 1kg', 'harga' => 28000, 'stok' => 7],
            ['kategori_id' => $sembako->id, 'nama_barang' => 'Tepung Terigu 1kg', 'harga' => 13000, 'stok' => 18],

            // ATK
            ['kategori_id' => $atk->id, 'nama_barang' => 'Buku Tulis Sidu 38', 'harga' => 4500, 'stok' => 60],
            ['kategori_id' => $atk->id, 'nama_barang' => 'Pulpen Standard AE7', 'harga' => 3000, 'stok' => 100],
            ['kategori_id' => $atk->id, 'nama_barang' => 'Kertas HVS A4 1 Rim', 'harga' => 52000, 'stok' => 6],

            // Galon
            ['kategori_id' => $galon->id, 'nama_barang' => 'Aqua Galon 19L (Isi Ulang)', 'harga' => 21000, 'stok' => 35],
            ['kategori_id' => $galon->id, 'nama_barang' => 'Le Minerale Galon 15L', 'harga' => 22000, 'stok' => 20],
            ['kategori_id' => $galon->id, 'nama_barang' => 'Aqua Botol 600ml', 'harga' => 4000, 'stok' => 100],

            // Peralatan Masak
            ['kategori_id' => $masak->id, 'nama_barang' => 'Wajan Teflon 24cm', 'harga' => 65000, 'stok' => 5],
            ['kategori_id' => $masak->id, 'nama_barang' => 'Spatula Stainless', 'harga' => 18000, 'stok' => 15],
            ['kategori_id' => $masak->id, 'nama_barang' => 'Panci Rebus 18cm', 'harga' => 45000, 'stok' => 12],
        ];

        $barangModels = [];
        foreach ($barangList as $item) {
            $barangModels[] = Barang::create($item);
        }

        // 4. Transaksi Dummy 7 Hari Terakhir (hanya menggunakan kasir1)
        $sampleTransactions = [
            ['days_ago' => 6, 'user' => $kasir1, 'items' => [[0, 2], [1, 2], [9, 1]]],
            ['days_ago' => 5, 'user' => $kasir1, 'items' => [[2, 3], [3, 10], [6, 5]]],
            ['days_ago' => 4, 'user' => $kasir1, 'items' => [[0, 1], [12, 1], [10, 2]]],
            ['days_ago' => 3, 'user' => $kasir1, 'items' => [[8, 2], [7, 10], [11, 6]]],
            ['days_ago' => 2, 'user' => $kasir1, 'items' => [[0, 3], [1, 4], [4, 2]]],
            ['days_ago' => 1, 'user' => $kasir1, 'items' => [[9, 3], [14, 1], [3, 8]]],
            ['days_ago' => 0, 'user' => $kasir1, 'items' => [[0, 2], [1, 2], [2, 2], [9, 2]]],
            ['days_ago' => 0, 'user' => $kasir1, 'items' => [[6, 6], [7, 5], [13, 2]]],
        ];

        foreach ($sampleTransactions as $idx => $trx) {
            $tanggal = Carbon::now()->subDays($trx['days_ago'])->setHour(9 + $idx)->setMinute(15);
            $total = 0;
            foreach ($trx['items'] as [$barangIdx, $qty]) {
                $total += $barangModels[$barangIdx]->harga * $qty;
            }
            $bayar = (int) (ceil($total / 10000) * 10000);
            $kembalian = $bayar - $total;

            $penjualan = Penjualan::create([
                'kode_transaksi' => 'TRX-' . $tanggal->format('Ymd') . '-' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT),
                'user_id' => $trx['user']->id,
                'tanggal_penjualan' => $tanggal,
                'total_harga' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
            ]);

            foreach ($trx['items'] as [$barangIdx, $qty]) {
                $barang = $barangModels[$barangIdx];
                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'barang_id' => $barang->id,
                    'jumlah' => $qty,
                    'harga_satuan' => $barang->harga,
                    'subtotal' => $barang->harga * $qty,
                ]);
            }
        }
    }
}
