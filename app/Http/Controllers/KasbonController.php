<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KasbonController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->cekLogin()) {
            return $redirect;
        }

        $status = $request->get('status', 'kasbon');
        $search = $request->get('search');

        $kasbonList = Penjualan::with(['user', 'detailPenjualan.barang'])
            ->when($status === 'kasbon', fn ($q) => $q->where('status_bayar', 'kasbon'))
            ->when($status === 'lunas', fn ($q) => $q->where('status_bayar', 'lunas')->whereNotNull('nama_pelanggan'))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_pelanggan', 'like', "%{$search}%")
                        ->orWhere('kode_transaksi', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('tanggal_penjualan')
            ->paginate(10)
            ->withQueryString();

        $totalPiutang = Penjualan::where('status_bayar', 'kasbon')->sum('total_harga');
        $jumlahKasbonAktif = Penjualan::where('status_bayar', 'kasbon')->count();

        return view('kasbon.index', compact('kasbonList', 'status', 'search', 'totalPiutang', 'jumlahKasbonAktif'));
    }

    public function lunasi(Penjualan $penjualan): RedirectResponse
    {
        if ($redirect = $this->cekLogin()) {
            return $redirect;
        }

        if ($penjualan->status_bayar === 'lunas') {
            return back()->with('error', 'Transaksi ini sudah berstatus lunas.');
        }

        $penjualan->update([
            'status_bayar' => 'lunas',
            'tanggal_lunas' => now()->toDateString(),
            'bayar' => $penjualan->total_harga,
            'kembalian' => 0,
        ]);

        return back()->with('success', "Kasbon {$penjualan->nama_pelanggan} ({$penjualan->kode_transaksi}) berhasil dilunasi.");
    }
}
