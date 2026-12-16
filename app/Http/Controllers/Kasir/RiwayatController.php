<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->cekKasir()) {
            return $redirect;
        }

        $search = $request->get('search');

        $transaksi = Penjualan::with(['detailPenjualan.barang'])
            ->where('user_id', Auth::id())
            ->when($search, fn ($q) => $q->where('kode_transaksi', 'like', "%{$search}%"))
            ->orderByDesc('tanggal_penjualan')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.riwayat', compact('transaksi', 'search'));
    }
}
