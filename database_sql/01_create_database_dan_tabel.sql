-- ============================================================
-- 1. CREATE DATABASE & TABEL — TOKO CAHAYA (project_uas)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `project_uas`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_0900_ai_ci;

USE `project_uas`;

-- 1. Tabel users (Admin & Kasir)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'kasir') NOT NULL DEFAULT 'kasir',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- 2. Tabel kategori
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL UNIQUE,
  `ikon` VARCHAR(100) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- 3. Tabel barang
CREATE TABLE IF NOT EXISTS `barang` (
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
  CONSTRAINT `fk_barang_kategori`
    FOREIGN KEY (`kategori_id`) REFERENCES `kategori`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Tabel diskon (Promo Item & Grosir)
CREATE TABLE IF NOT EXISTS `diskon` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `barang_id` INT NULL,
  `nama_promo` VARCHAR(150) NOT NULL,
  `tipe` ENUM('persen', 'nominal') NOT NULL DEFAULT 'persen',
  `nilai_diskon` INT NOT NULL DEFAULT 0,
  `minimal_qty` INT NOT NULL DEFAULT 1,
  `status` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_diskon_barang`
    FOREIGN KEY (`barang_id`) REFERENCES `barang`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Tabel barang_masuk (Restock dari Supplier)
CREATE TABLE IF NOT EXISTS `barang_masuk` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `barang_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `nama_supplier` VARCHAR(150) NOT NULL,
  `jumlah_masuk` INT NOT NULL,
  `harga_beli_satuan` INT NOT NULL,
  `tanggal_masuk` DATE NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_barang_masuk_barang`
    FOREIGN KEY (`barang_id`) REFERENCES `barang`(`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_barang_masuk_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Tabel penjualan (Header Transaksi POS & Kasbon)
CREATE TABLE IF NOT EXISTS `penjualan` (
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
  CONSTRAINT `fk_penjualan_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Tabel detail_penjualan (Rincian Item & Snapshot Harga Laba)
CREATE TABLE IF NOT EXISTS `detail_penjualan` (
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
  CONSTRAINT `fk_detail_penjualan`
    FOREIGN KEY (`penjualan_id`) REFERENCES `penjualan`(`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_detail_barang`
    FOREIGN KEY (`barang_id`) REFERENCES `barang`(`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;
