<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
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

        return view('admin.barang.index', compact('barang', 'kategoriList', 'kategoriId', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimal' => ['required', 'integer', 'min:0'],
            'tanggal_expired' => ['nullable', 'date'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        Barang::create($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimal' => ['required', 'integer', 'min:0'],
            'tanggal_expired' => ['nullable', 'date'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        $barang->update($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $barang->delete();

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil dihapus.');
    }
}
