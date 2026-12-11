<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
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

        // Rekap laba bersih per tanggal: (harga_jual_saat_transaksi - diskon_item - harga_beli_saat_transaksi) * jumlah
        $labaPerTanggal = DetailPenjualan::query()
            ->join('penjualan', 'detail_penjualan.penjualan_id', '=', 'penjualan.id')
            ->whereBetween('penjualan.tanggal_penjualan', [$start, $end])
            ->select(
                DB::raw('DATE(penjualan.tanggal_penjualan) as tanggal'),
                DB::raw('COALESCE(SUM((detail_penjualan.harga_jual_saat_transaksi - detail_penjualan.diskon_item - detail_penjualan.harga_beli_saat_transaksi) * detail_penjualan.jumlah), 0) as total_laba')
            )
            ->groupBy(DB::raw('DATE(penjualan.tanggal_penjualan)'))
            ->pluck('total_laba', 'tanggal');

        foreach ($rekapHarian as $row) {
            $row->total_laba = (int) ($labaPerTanggal[$row->tanggal] ?? 0);
        }

        $totalOmzet = (int) $rekapHarian->sum('total_omzet');
        $totalDiskon = (int) $rekapHarian->sum('total_diskon');
        $totalLaba = (int) $rekapHarian->sum('total_laba');
        $totalTransaksi = (int) $rekapHarian->sum('jumlah_transaksi');

        return view('admin.laporan.index', compact(
            'startDate',
            'endDate',
            'rekapHarian',
            'totalOmzet',
            'totalDiskon',
            'totalLaba',
            'totalTransaksi'
        ));
    }
}
