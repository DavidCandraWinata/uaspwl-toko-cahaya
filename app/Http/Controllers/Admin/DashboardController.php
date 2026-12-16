<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $now = Carbon::now();

        // 1. KPI: Total Penjualan Bulan Ini
        $penjualanBulanIni = (int) Penjualan::whereYear('tanggal_penjualan', $now->year)
            ->whereMonth('tanggal_penjualan', $now->month)
            ->sum('total_harga');

        // 2. KPI: Total Laba Bersih Bulan Ini
        // Rumus: (harga_jual_saat_transaksi - diskon_item - harga_beli_saat_transaksi) * jumlah
        $labaBulanIni = (int) DetailPenjualan::query()
            ->join('penjualan', 'detail_penjualan.penjualan_id', '=', 'penjualan.id')
            ->whereYear('penjualan.tanggal_penjualan', $now->year)
            ->whereMonth('penjualan.tanggal_penjualan', $now->month)
            ->selectRaw('COALESCE(SUM((detail_penjualan.harga_jual_saat_transaksi - detail_penjualan.diskon_item - detail_penjualan.harga_beli_saat_transaksi) * detail_penjualan.jumlah), 0) as total_laba')
            ->value('total_laba');

        // 3. KPI: Total Kasbon Belum Lunas
        $totalKasbonBelumLunas = (int) Penjualan::where('status_bayar', 'kasbon')->sum('total_harga');
        $jumlahKasbonBelumLunas = Penjualan::where('status_bayar', 'kasbon')->count();

        // 4. KPI: Jumlah Barang Stok Menipis (stok <= stok_minimal)
        $stokMenipis = Barang::with('kategori')
            ->whereColumn('stok', '<=', 'stok_minimal')
            ->orderBy('stok')
            ->get();
        $jumlahStokMenipis = $stokMenipis->count();

        // Peringatan Barang Expired / Hampir Expired (<= 30 hari)
        $barangExpired = Barang::with('kategori')
            ->whereNotNull('tanggal_expired')
            ->whereDate('tanggal_expired', '<=', Carbon::today()->addDays(30))
            ->orderBy('tanggal_expired')
            ->get();

        // Grafik Perbandingan Penjualan vs Laba (7 Hari Terakhir)
        $harianLabels = [];
        $harianPenjualan = [];
        $harianLaba = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $harianLabels[] = $date->translatedFormat('D, d M');

            $harianPenjualan[] = (int) Penjualan::whereDate('tanggal_penjualan', $date)->sum('total_harga');

            $harianLaba[] = (int) DetailPenjualan::query()
                ->join('penjualan', 'detail_penjualan.penjualan_id', '=', 'penjualan.id')
                ->whereDate('penjualan.tanggal_penjualan', $date)
                ->selectRaw('COALESCE(SUM((detail_penjualan.harga_jual_saat_transaksi - detail_penjualan.diskon_item - detail_penjualan.harga_beli_saat_transaksi) * detail_penjualan.jumlah), 0) as laba')
                ->value('laba');
        }

        // Grafik Perbandingan Penjualan vs Laba (6 Bulan Terakhir)
        $bulananLabels = [];
        $bulananPenjualan = [];
        $bulananLaba = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $bulananLabels[] = $month->translatedFormat('M Y');

            $bulananPenjualan[] = (int) Penjualan::whereYear('tanggal_penjualan', $month->year)
                ->whereMonth('tanggal_penjualan', $month->month)
                ->sum('total_harga');

            $bulananLaba[] = (int) DetailPenjualan::query()
                ->join('penjualan', 'detail_penjualan.penjualan_id', '=', 'penjualan.id')
                ->whereYear('penjualan.tanggal_penjualan', $month->year)
                ->whereMonth('penjualan.tanggal_penjualan', $month->month)
                ->selectRaw('COALESCE(SUM((detail_penjualan.harga_jual_saat_transaksi - detail_penjualan.diskon_item - detail_penjualan.harga_beli_saat_transaksi) * detail_penjualan.jumlah), 0) as laba')
                ->value('laba');
        }

        // Widget Top 5 Best Seller
        $topBestSellers = DetailPenjualan::query()
            ->join('barang', 'detail_penjualan.barang_id', '=', 'barang.id')
            ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->select(
                'barang.id',
                'barang.nama_barang',
                'barang.gambar',
                'barang.harga',
                'kategori.nama_kategori',
                'kategori.ikon',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual'),
                DB::raw('SUM(detail_penjualan.subtotal) as total_omzet')
            )
            ->groupBy('barang.id', 'barang.nama_barang', 'barang.gambar', 'barang.harga', 'kategori.nama_kategori', 'kategori.ikon')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'penjualanBulanIni',
            'labaBulanIni',
            'totalKasbonBelumLunas',
            'jumlahKasbonBelumLunas',
            'stokMenipis',
            'jumlahStokMenipis',
            'barangExpired',
            'harianLabels',
            'harianPenjualan',
            'harianLaba',
            'bulananLabels',
            'bulananPenjualan',
            'bulananLaba',
            'topBestSellers'
        ));
    }
}
