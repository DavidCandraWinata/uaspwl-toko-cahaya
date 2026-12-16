<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // Rekap penjualan per tanggal
        $rekapHarian = Penjualan::query()
            ->whereBetween('tanggal_penjualan', [$start, $end])
            ->select(
                DB::raw('DATE(tanggal_penjualan) as tanggal'),
                DB::raw('COUNT(id) as jumlah_transaksi'),
                DB::raw('SUM(total_harga) as total_omzet'),
                DB::raw('SUM(total_diskon) as total_diskon')
            )
            ->groupBy(DB::raw('DATE(tanggal_penjualan)'))
            ->orderBy('tanggal', 'desc')
            ->get();

        // Rekap modal & laba bersih per tanggal:
        // Modal: harga_beli_saat_transaksi * jumlah
        // Laba: (harga_jual_saat_transaksi - diskon_item - harga_beli_saat_transaksi) * jumlah
        $detailPerTanggal = DetailPenjualan::query()
            ->join('penjualan', 'detail_penjualan.penjualan_id', '=', 'penjualan.id')
            ->whereBetween('penjualan.tanggal_penjualan', [$start, $end])
            ->select(
                DB::raw('DATE(penjualan.tanggal_penjualan) as tanggal'),
                DB::raw('COALESCE(SUM(detail_penjualan.harga_beli_saat_transaksi * detail_penjualan.jumlah), 0) as total_modal'),
                DB::raw('COALESCE(SUM((detail_penjualan.harga_jual_saat_transaksi - detail_penjualan.diskon_item - detail_penjualan.harga_beli_saat_transaksi) * detail_penjualan.jumlah), 0) as total_laba')
            )
            ->groupBy(DB::raw('DATE(penjualan.tanggal_penjualan)'))
            ->get()
            ->keyBy('tanggal');

        foreach ($rekapHarian as $row) {
            $detail = $detailPerTanggal[$row->tanggal] ?? null;
            $row->total_modal = (int) ($detail->total_modal ?? 0);
            $row->total_laba = (int) ($detail->total_laba ?? 0);
        }

        // Daftar barang terlaris berdasarkan jumlah unit terjual
        $barangTerlaris = DetailPenjualan::query()
            ->join('penjualan', 'detail_penjualan.penjualan_id', '=', 'penjualan.id')
            ->join('barang', 'detail_penjualan.barang_id', '=', 'barang.id')
            ->whereBetween('penjualan.tanggal_penjualan', [$start, $end])
            ->select(
                'barang.id',
                'barang.nama_barang',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual')
            )
            ->groupBy('barang.id', 'barang.nama_barang')
            ->orderByDesc('total_terjual')
            ->get();

        $totalOmzet = (int) $rekapHarian->sum('total_omzet');
        $totalModal = (int) $rekapHarian->sum('total_modal');
        $totalLaba = (int) $rekapHarian->sum('total_laba');
        $totalTransaksi = (int) $rekapHarian->sum('jumlah_transaksi');

        return view('admin.laporan.index', compact(
            'startDate',
            'endDate',
            'rekapHarian',
            'barangTerlaris',
            'totalOmzet',
            'totalModal',
            'totalLaba',
            'totalTransaksi'
        ));
    }
}
