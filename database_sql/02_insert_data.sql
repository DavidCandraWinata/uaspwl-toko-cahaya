-- ============================================================
-- 2. INSERT DATA AWAL — TOKO CAHAYA (project_uas)
-- ============================================================

USE `project_uas`;

-- 1. Akun Default (Password terenkripsi Bcrypt)
--    admin  -> admin123
--    kasir1 -> kasir123
--    kasir2 -> kasir123
INSERT INTO `users` (`id`, `name`, `password`, `role`) VALUES
(1, 'admin',  '$2y$12$iKmzr9PsYco6GeHepLtOReYromHOUh3n51rnAgZKiD25fNiaXHhBW', 'admin'),
(2, 'kasir1', '$2y$12$sX2IUNmP8Ulx0COlE28Uf..eqX1TS4dAfuOHf1ColiglDy5xZAgSW', 'kasir'),
(3, 'kasir2', '$2y$12$sX2IUNmP8Ulx0COlE28Uf..eqX1TS4dAfuOHf1ColiglDy5xZAgSW', 'kasir');

-- 2. Kategori Barang
INSERT INTO `kategori` (`id`, `nama_kategori`, `ikon`) VALUES
(1, 'Sembako', 'fa-solid fa-basket-shopping'),
(2, 'ATK', 'fa-solid fa-pen-ruler'),
(3, 'Galon', 'fa-solid fa-bottle-water'),
(4, 'Peralatan Masak', 'fa-solid fa-kitchen-set');

-- 3. Data Barang
INSERT INTO `barang` (`id`, `kategori_id`, `nama_barang`, `harga`, `harga_beli`, `stok`, `stok_minimal`, `gambar`) VALUES
(1,  1, 'Beras 5kg',                  68000, 56000, 25,  8, NULL),
(2,  1, 'Minyak Goreng 1L',           19000, 15500, 30,  8, NULL),
(3,  1, 'Gula Pasir 1kg',             17000, 14000, 40,  8, NULL),
(4,  1, 'Indomie Goreng',              3500,  2800, 80, 10, NULL),
(5,  1, 'Telur Ayam 1kg',             28000, 23000,  7,  8, NULL),
(6,  1, 'Tepung Terigu 1kg',          13000, 10500, 18,  8, NULL),
(7,  2, 'Buku Tulis Sidu 38',          4500,  3200, 60, 10, NULL),
(8,  2, 'Pulpen Standard AE7',         3000,  2000, 95, 10, NULL),
(9,  2, 'Kertas HVS A4 1 Rim',        52000, 43000,  6,  8, NULL),
(10, 3, 'Aqua Galon 19L (Isi Ulang)', 21000, 16000, 35,  8, NULL),
(11, 3, 'Le Minerale Galon 15L',      22000, 17500, 20,  8, NULL),
(12, 3, 'Aqua Botol 600ml',            4000,  2800, 90, 10, NULL),
(13, 4, 'Wajan Teflon 24cm',          65000, 50000,  5,  8, NULL),
(14, 4, 'Spatula Stainless',          18000, 13000, 15,  5, NULL),
(15, 4, 'Panci Rebus 18cm',           45000, 35000, 12,  5, NULL),
(16, 1, 'Kecap Manis Bango 210ml',    14000, 11500, 24,  6, NULL),
(17, 1, 'Kopi Kapal Api Special 165g',16500, 13500, 30,  8, NULL),
(18, 2, 'Penghapus Faber-Castell',     3500,  2200, 50, 10, NULL),
(19, 3, 'Vit Galon 19L (Isi Ulang)',  18000, 14000, 25,  8, NULL),
(20, 4, 'Pisau Dapur Stainless',      22000, 16000, 14,  5, NULL);

-- 4. Promo & Diskon
INSERT INTO `diskon` (`id`, `barang_id`, `nama_promo`, `tipe`, `nilai_diskon`, `minimal_qty`, `status`) VALUES
(1, 4, 'Grosir Indomie (Min 5)', 'nominal', 500, 5, 'aktif'),
(2, 1, 'Promo Hemat Beras 5%',   'persen',    5, 1, 'aktif');

-- 5. Riwayat Barang Masuk (Restock Supplier)
INSERT INTO `barang_masuk` (`id`, `barang_id`, `user_id`, `nama_supplier`, `jumlah_masuk`, `harga_beli_satuan`, `tanggal_masuk`) VALUES
(1, 1, 1, 'Agen Sembako Makmur', 20, 56000, CURDATE() - INTERVAL 3 DAY),
(2, 4, 1, 'Distributor Indofood', 50, 2800, CURDATE() - INTERVAL 2 DAY);

-- 6. Contoh Transaksi Penjualan (Lunas & Kasbon)
INSERT INTO `penjualan` (`id`, `kode_transaksi`, `user_id`, `nama_pelanggan`, `tanggal_penjualan`, `total_harga`, `total_diskon`, `bayar`, `kembalian`, `status_bayar`, `tanggal_lunas`) VALUES
(1, 'TRX-20261210-0001', 2, NULL,       NOW() - INTERVAL 2 DAY, 174000, 0,    200000, 26000, 'lunas',  CURDATE() - INTERVAL 2 DAY),
(2, 'TRX-20261211-0002', 2, 'Ibu Siti', NOW() - INTERVAL 1 DAY,  82000, 2500,      0,     0, 'kasbon', NULL),
(3, 'TRX-20261211-0003', 2, NULL,       NOW(),                   75000, 0,    100000, 25000, 'lunas',  CURDATE());

-- 7. Detail Penjualan (dengan snapshot harga beli & jual)
INSERT INTO `detail_penjualan` (`penjualan_id`, `barang_id`, `jumlah`, `harga_satuan`, `harga_beli_saat_transaksi`, `harga_jual_saat_transaksi`, `diskon_item`, `subtotal`) VALUES
(1, 1, 2, 68000, 56000, 68000,   0, 136000),
(1, 2, 2, 19000, 15500, 19000,   0,  38000),
(2, 4, 5,  3500,  2800,  3500, 500,  15000),
(2, 1, 1, 68000, 56000, 68000,   0,  67000),
(3, 10, 2, 21000, 16000, 21000,  0,  42000),
(3, 7,  6,  4500,  3200,  4500,  0,  27000),
(3, 8,  2,  3000,  2000,  3000,  0,   6000);
