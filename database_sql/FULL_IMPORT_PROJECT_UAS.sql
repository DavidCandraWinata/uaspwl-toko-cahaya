-- ============================================================
-- FULL IMPORT DATABASE TOKO CAHAYA (project_uas) — 1 KLIK JALAN
-- Kompatibel dengan MySQL 8 (Laragon) maupun MariaDB (XAMPP)
-- ============================================================

DROP DATABASE IF EXISTS `project_uas`;
CREATE DATABASE `project_uas` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `project_uas`;

-- 1. Tabel users
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'kasir') NOT NULL DEFAULT 'kasir',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- 2. Tabel kategori
CREATE TABLE `kategori` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL UNIQUE,
  `ikon` VARCHAR(100) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- 3. Tabel barang
CREATE TABLE `barang` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kategori_id` INT NOT NULL,
  `nama_barang` VARCHAR(150) NOT NULL,
  `harga` INT NOT NULL DEFAULT 0,
  `harga_beli` INT NOT NULL DEFAULT 0,
  `stok` INT NOT NULL DEFAULT 0,
  `stok_minimal` INT NOT NULL DEFAULT 5,
  `tanggal_expired` DATE NULL,
  `gambar` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Tabel barang_masuk
CREATE TABLE `barang_masuk` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `barang_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `nama_supplier` VARCHAR(150) NOT NULL,
  `jumlah_masuk` INT NOT NULL,
  `harga_beli_satuan` INT NOT NULL,
  `tanggal_masuk` DATE NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_bm_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bm_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Tabel penjualan
CREATE TABLE `penjualan` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kode_transaksi` VARCHAR(50) NOT NULL UNIQUE,
  `user_id` INT NOT NULL,
  `nama_pelanggan` VARCHAR(150) NULL,
  `tanggal_penjualan` DATETIME NOT NULL,
  `total_harga` INT NOT NULL DEFAULT 0,
  `total_diskon` INT NOT NULL DEFAULT 0,
  `bayar` INT NOT NULL DEFAULT 0,
  `kembalian` INT NOT NULL DEFAULT 0,
  `status_bayar` ENUM('lunas', 'kasbon') NOT NULL DEFAULT 'lunas',
  `tanggal_lunas` DATE NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_pj_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Tabel detail_penjualan
CREATE TABLE `detail_penjualan` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `penjualan_id` INT NOT NULL,
  `barang_id` INT NOT NULL,
  `jumlah` INT NOT NULL,
  `harga_satuan` INT NOT NULL,
  `harga_beli_saat_transaksi` INT NOT NULL DEFAULT 0,
  `harga_jual_saat_transaksi` INT NOT NULL DEFAULT 0,
  `diskon_item` INT NOT NULL DEFAULT 0,
  `subtotal` INT NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_dp_penjualan` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualan`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_dp_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- DATA AWAL (3 Akun, 5 Kategori, 21 Barang + Foto, Transaksi)
-- Login Admin : admin  / admin123
-- Login Kasir : kasir1 / kasir123
-- ============================================================

INSERT INTO `users` (`id`, `name`, `password`, `role`) VALUES
(1, 'admin',  '$2y$12$iKmzr9PsYco6GeHepLtOReYromHOUh3n51rnAgZKiD25fNiaXHhBW', 'admin'),
(2, 'kasir1', '$2y$12$sX2IUNmP8Ulx0COlE28Uf..eqX1TS4dAfuOHf1ColiglDy5xZAgSW', 'kasir'),
(3, 'kasir2', '$2y$12$sX2IUNmP8Ulx0COlE28Uf..eqX1TS4dAfuOHf1ColiglDy5xZAgSW', 'kasir');

INSERT INTO `kategori` (`id`, `nama_kategori`, `ikon`) VALUES
(1, 'Sembako', 'fa-solid fa-basket-shopping'),
(2, 'ATK', 'fa-solid fa-pen-ruler'),
(3, 'Galon', 'fa-solid fa-bottle-water'),
(4, 'Peralatan Masak', 'fa-solid fa-kitchen-set'),
(5, 'Obat', 'fa-solid fa-capsules');

INSERT INTO `barang` (`id`, `kategori_id`, `nama_barang`, `harga`, `harga_beli`, `stok`, `stok_minimal`, `tanggal_expired`, `gambar`) VALUES
(1,  1, 'Beras serang 25kg',           12000, 10000,  29,  8, NULL,         'barang/tO68ZcSdYEgcvpnRlYXCRT4Imw2xgKU49NdkhnDt.jpg'),
(2,  1, 'Minyak Goreng 1L',            19000, 16000,  34,  8, '2027-03-26', 'barang/iiMUtQQnbGad5OO48HiSFhpUq85guyQi2EYsdCR3.png'),
(3,  1, 'Gula Pasir 1kg',              17000, 13600,  40,  8, NULL,         'barang/vWUAIfpLa7gVMeb087iHl4n8pNAgCEam79I4HCrS.jpg'),
(4,  1, 'Indomie Goreng',               3500,  2800,  31,  8, '2027-01-09', 'barang/8MjeD81F75mK4pWJtcwCJtU4EnF4iySCkVXmxbCt.jpg'),
(5,  2, 'Kertas folio',                  500,   300,   7,  8, NULL,         'barang/VA3vgE9h8RzORpCBvhgdzKjztOvU6N0TxBlrlqGv.png'),
(6,  1, 'Tepung Terigu 1kg',           13000, 10400,  17,  8, NULL,         'barang/N1if3y4Upqjl9fW5UtZ5hx574ckN2I9hV7t6Rbtz.png'),
(7,  2, 'Buku Tulis Sidu 38',           4500,  3600,  52,  8, NULL,         'barang/kCJo8QzuxrTlpFMMqoLh8G48E733d4CLlkypTu4j.jpg'),
(8,  2, 'Pulpen Standard AE7',          3000,  2400, 100,  8, NULL,         'barang/8ClogZX6izbeqHiacFUJL8h3bXpbwFPwYFkyBGaJ.jpg'),
(9,  2, 'Kertas HVS F4 1 Rim',         42000, 35000,  15,  8, NULL,         'barang/JIgNBw34avMZglJbv3HXzDATNrdMMEhXnMYgQTxd.png'),
(10, 3, 'Aqua Galon 19L (Isi Ulang)',  21000, 16800,  34,  8, NULL,         'barang/rS1NgGTxJqMGAQqT6Um4XfYI3zTzaXRi11GI21YZ.jpg'),
(11, 3, 'Le Minerale Galon 15L',       22000, 17600,  19,  8, NULL,         'barang/0mqx3mbFsQj3ib85FHmw1CPIfPzsDvvhtU5RwOaS.png'),
(12, 3, 'Aqua Botol 600ml',             4000,  3200,  99,  8, NULL,         'barang/hQsjNDWgkhVZkUbLXdp0Q8yPV091E6nJYrxPmTIz.jpg'),
(13, 4, 'Wajan Teflon 24cm',           65000, 52000,   5,  5, NULL,         'barang/7h1e3to5ypLAAX5p0HRKThgIB68ukRtwuo0wbAPL.png'),
(14, 4, 'Spatula Stainless',           18000, 14400,  15,  8, NULL,         'barang/V3y4eNMfZB6zJFCv1OMXxrD76l9Oc2COvYaG9p2q.png'),
(15, 4, 'Panci Rebus 18cm',            45000, 36000,  12,  8, NULL,         'barang/SQAoz6C6KcrB58pkGFtxl7gbRgHt0V8e3Psud4wp.png'),
(18, 1, 'Kecap Manis Bango 950ml',     14000, 11500,  23,  6, '2027-08-15', 'barang/12I3s4V3ef82yaJDHJKTxReeLySoQy2B2iXiN7MS.jpg'),
(19, 1, 'Kopi Kapal Api Special 165g', 16500, 13500,  30,  8, '2027-10-15', 'barang/NF9yIBWdpIEaFWfc8qwDISKrL3DP0xXQV6VeVNVZ.png'),
(20, 2, 'Penghapus Faber-Castell',      3500,  2200,  50, 10, NULL,         'barang/IcmaE5HYRzvz80pjQLwaXipfzWvHlDBZzBAIgL8A.jpg'),
(21, 4, 'Selang Kompor',               50000, 45000,  25,  8, NULL,         'barang/jziNMzHzHVxl6ntShDlsUu11n2xokHZuaokU4d45.png'),
(22, 4, 'Pisau Dapur Stainless',       22000, 16000,  14,  5, NULL,         'barang/cV7QjTyPUJmAyGT0nyEbkwLJo0HkytcRzxzlKI3B.png'),
(23, 5, 'Oskadon',                      6000,  5000,  27,  5, '2027-02-11', 'barang/OOHPtvPYY8u9JXxt9XpW3ZmggWWdeVr5Xvchp4Cd.jpg');

INSERT INTO `barang_masuk` (`id`, `barang_id`, `user_id`, `nama_supplier`, `jumlah_masuk`, `harga_beli_satuan`, `tanggal_masuk`) VALUES
(1, 1, 1, 'Agen Sembako Makmur', 20, 10000, CURDATE() - INTERVAL 3 DAY),
(2, 4, 1, 'Distributor Indofood', 50,  2800, CURDATE() - INTERVAL 2 DAY);

INSERT INTO `penjualan` (`id`, `kode_transaksi`, `user_id`, `nama_pelanggan`, `tanggal_penjualan`, `total_harga`, `total_diskon`, `bayar`, `kembalian`, `status_bayar`, `tanggal_lunas`) VALUES
(1, 'TRX-20261210-0001', 2, NULL,       NOW() - INTERVAL 2 DAY, 62000, 0, 100000, 38000, 'lunas',  CURDATE() - INTERVAL 2 DAY),
(2, 'TRX-20261211-0002', 2, 'Ibu Siti', NOW() - INTERVAL 1 DAY, 34500, 0,      0,     0, 'kasbon', NULL),
(3, 'TRX-20261211-0003', 2, NULL,       NOW(),                  75000, 0, 100000, 25000, 'lunas',  CURDATE());

INSERT INTO `detail_penjualan` (`penjualan_id`, `barang_id`, `jumlah`, `harga_satuan`, `harga_beli_saat_transaksi`, `harga_jual_saat_transaksi`, `diskon_item`, `subtotal`) VALUES
(1,  1, 2, 12000, 10000, 12000, 0, 24000),
(1,  2, 2, 19000, 16000, 19000, 0, 38000),
(2,  4, 5,  3500,  2800,  3500, 0, 17500),
(2,  3, 1, 17000, 13600, 17000, 0, 17000),
(3, 10, 2, 21000, 16800, 21000, 0, 42000),
(3,  7, 6,  4500,  3600,  4500, 0, 27000),
(3,  8, 2,  3000,  2400,  3000, 0,  6000);
