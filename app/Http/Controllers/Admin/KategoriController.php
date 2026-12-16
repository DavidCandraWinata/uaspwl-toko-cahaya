<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $kategori = Kategori::withCount('barang')->orderBy('id', 'asc')->paginate(10);

        return view('admin.kategori.index', compact('kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori,nama_kategori'],
            'ikon' => ['nullable', 'string', 'max:100'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ]);

        Kategori::create($validated);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategori', 'nama_kategori')->ignore($kategori->id)],
            'ikon' => ['nullable', 'string', 'max:100'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ]);

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori barang berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        if ($kategori->barang()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki data barang.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori barang berhasil dihapus.');
    }
}
