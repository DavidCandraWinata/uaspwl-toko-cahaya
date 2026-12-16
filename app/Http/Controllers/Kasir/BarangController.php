<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->cekKasir()) {
            return $redirect;
        }

        $kategoriId = $request->get('kategori_id');
        $search = $request->get('search');

        $barang = Barang::with('kategori')
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
            ->when($search, fn ($q) => $q->where('nama_barang', 'like', "%{$search}%"))
            ->orderBy('nama_barang')
            ->get();

        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('kasir.barang', compact('barang', 'kategoriList', 'kategoriId', 'search'));
    }
}
