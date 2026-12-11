<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update tabel barang
        Schema::table('barang', function (Blueprint $table) {
            if (! Schema::hasColumn('barang', 'gambar')) {
                $table->string('gambar')->nullable()->after('stok');
            }
            if (! Schema::hasColumn('barang', 'harga_beli')) {
                $table->integer('harga_beli')->default(0)->after('harga');
            }
            if (! Schema::hasColumn('barang', 'stok_minimal')) {
                $table->integer('stok_minimal')->default(5)->after('stok');
            }
        });

        // 2. Tabel baru: diskon
        if (! Schema::hasTable('diskon')) {
            Schema::create('diskon', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('barang_id')->nullable();
                $table->string('nama_promo', 150);
                $table->enum('tipe', ['persen', 'nominal'])->default('persen');
                $table->integer('nilai_diskon')->default(0);
                $table->integer('minimal_qty')->default(1);
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

                $table->foreign('barang_id')->references('id')->on('barang')->onDelete('cascade');
            });
        }

        // 3. Tabel baru: barang_masuk
        if (! Schema::hasTable('barang_masuk')) {
            Schema::create('barang_masuk', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('barang_id');
                $table->integer('user_id');
                $table->string('nama_supplier', 150);
                $table->integer('jumlah_masuk');
                $table->integer('harga_beli_satuan');
                $table->date('tanggal_masuk');

                $table->foreign('barang_id')->references('id')->on('barang')->onDelete('cascade');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // 4. Update tabel penjualan (transaksi)
        Schema::table('penjualan', function (Blueprint $table) {
            if (! Schema::hasColumn('penjualan', 'nama_pelanggan')) {
                $table->string('nama_pelanggan', 150)->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('penjualan', 'total_diskon')) {
                $table->integer('total_diskon')->default(0)->after('total_harga');
            }
            if (! Schema::hasColumn('penjualan', 'status_bayar')) {
                $table->enum('status_bayar', ['lunas', 'kasbon'])->default('lunas')->after('kembalian');
            }
            if (! Schema::hasColumn('penjualan', 'tanggal_lunas')) {
                $table->date('tanggal_lunas')->nullable()->after('status_bayar');
            }
        });

        // 5. Update tabel detail_penjualan (detail_transaksi)
        Schema::table('detail_penjualan', function (Blueprint $table) {
            if (! Schema::hasColumn('detail_penjualan', 'harga_beli_saat_transaksi')) {
                $table->integer('harga_beli_saat_transaksi')->default(0)->after('harga_satuan');
            }
            if (! Schema::hasColumn('detail_penjualan', 'harga_jual_saat_transaksi')) {
                $table->integer('harga_jual_saat_transaksi')->default(0)->after('harga_beli_saat_transaksi');
            }
            if (! Schema::hasColumn('detail_penjualan', 'diskon_item')) {
                $table->integer('diskon_item')->default(0)->after('harga_jual_saat_transaksi');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuk');
        Schema::dropIfExists('diskon');

        Schema::table('detail_penjualan', function (Blueprint $table) {
            $table->dropColumn(['harga_beli_saat_transaksi', 'harga_jual_saat_transaksi', 'diskon_item']);
        });

        Schema::table('penjualan', function (Blueprint $table) {
            $table->dropColumn(['nama_pelanggan', 'total_diskon', 'status_bayar', 'tanggal_lunas']);
        });

        Schema::table('barang', function (Blueprint $table) {
            $table->dropColumn(['harga_beli', 'stok_minimal']);
        });
    }
};
