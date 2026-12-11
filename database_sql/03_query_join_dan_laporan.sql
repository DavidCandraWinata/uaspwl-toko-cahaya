-- ============================================================
-- 3. KUMPULAN QUERY JOIN & LAPORAN — TOKO CAHAYA (project_uas)
-- ============================================================

USE `project_uas`;

-- 1. Menampilkan Daftar Barang beserta Nama Kategorinya (INNER JOIN)
SELECT
  b.id,
  b.nama_barang,
  k.nama_kategori,
  b.harga_beli,
  b.harga AS harga_jual,
  b.stok,
  b.stok_minimal
FROM barang b
INNER JOIN kategori k ON b.kategori_id = k.id
ORDER BY b.nama_barang ASC;

-- 2. Menampilkan Barang yang Stoknya Menipis (stok <= stok_minimal)
SELECT
  b.nama_barang,
  k.nama_kategori,
  b.stok,
  b.stok_minimal
FROM barang b
INNER JOIN kategori k ON b.kategori_id = k.id
WHERE b.stok <= b.stok_minimal
ORDER BY b.stok ASC;

-- 3. Menampilkan Daftar Promo Diskon Aktif beserta Target Barangnya (LEFT JOIN)
SELECT
  d.nama_promo,
  COALESCE(b.nama_barang, 'Semua Barang (Umum)') AS target_barang,
  d.tipe,
  d.nilai_diskon,
  d.minimal_qty,
  d.status
FROM diskon d
LEFT JOIN barang b ON d.barang_id = b.id
WHERE d.status = 'aktif';

-- 4. Menampilkan Riwayat Barang Masuk / Restock beserta Barang & Petugas (INNER JOIN 3 Tabel)
SELECT
  bm.tanggal_masuk,
  b.nama_barang,
  bm.nama_supplier,
  bm.jumlah_masuk,
  bm.harga_beli_satuan,
  (bm.jumlah_masuk * bm.harga_beli_satuan) AS total_belanja_restock,
  u.name AS petugas
FROM barang_masuk bm
INNER JOIN barang b ON bm.barang_id = b.id
INNER JOIN users u ON bm.user_id = u.id
ORDER BY bm.tanggal_masuk DESC;

-- 5. Menampilkan Detail Transaksi Lengkap (Penjualan + Kasir + Detail + Barang)
SELECT
  p.kode_transaksi,
  p.tanggal_penjualan,
  u.name AS nama_kasir,
  COALESCE(p.nama_pelanggan, 'Umum') AS pelanggan,
  p.status_bayar,
  b.nama_barang,
  dp.jumlah,
  dp.harga_jual_saat_transaksi,
  dp.diskon_item,
  dp.subtotal
FROM penjualan p
INNER JOIN users u ON p.user_id = u.id
INNER JOIN detail_penjualan dp ON dp.penjualan_id = p.id
INNER JOIN barang b ON dp.barang_id = b.id
ORDER BY p.tanggal_penjualan DESC;

-- 6. Laporan Penjualan & Laba Bersih Harian (GROUP BY Tanggal)
-- Rumus Laba: (harga_jual_saat_transaksi - diskon_item - harga_beli_saat_transaksi) * jumlah
SELECT
  DATE(p.tanggal_penjualan) AS tanggal,
  COUNT(DISTINCT p.id) AS jumlah_transaksi,
  SUM(dp.subtotal) AS total_penjualan,
  SUM((dp.harga_jual_saat_transaksi - dp.diskon_item - dp.harga_beli_saat_transaksi) * dp.jumlah) AS total_laba_bersih
FROM penjualan p
INNER JOIN detail_penjualan dp ON dp.penjualan_id = p.id
GROUP BY DATE(p.tanggal_penjualan)
ORDER BY tanggal DESC;

-- 7. Top 5 Barang Terlaris (Best Seller)
SELECT
  b.nama_barang,
  k.nama_kategori,
  SUM(dp.jumlah) AS total_terjual,
  SUM(dp.subtotal) AS total_omzet
FROM detail_penjualan dp
INNER JOIN barang b ON dp.barang_id = b.id
LEFT JOIN kategori k ON b.kategori_id = k.id
GROUP BY b.id, b.nama_barang, k.nama_kategori
ORDER BY total_terjual DESC
LIMIT 5;

-- 8. Daftar Kasbon (Piutang Belum Lunas)
SELECT
  p.kode_transaksi,
  p.nama_pelanggan,
  p.tanggal_penjualan,
  p.total_harga AS total_tagihan,
  u.name AS dilayani_oleh,
  p.status_bayar
FROM penjualan p
INNER JOIN users u ON p.user_id = u.id
WHERE p.status_bayar = 'kasbon'
ORDER BY p.tanggal_penjualan DESC;
