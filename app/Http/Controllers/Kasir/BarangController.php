<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(): View
    {
        $barang = Barang::with(['kategori', 'diskonAktif'])
            ->orderBy('nama_barang')
            ->get();

        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('kasir.barang', compact('barang', 'kategoriList'));
    }
}
