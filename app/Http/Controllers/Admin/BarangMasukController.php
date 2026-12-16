<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BarangMasukController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $selectedBarangId = $request->get('barang_id');
        $barangList = Barang::with('kategori')->orderBy('nama_barang')->get();
        $riwayat = BarangMasuk::with(['barang', 'user'])
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.barang_masuk.index', compact('barangList', 'riwayat', 'selectedBarangId'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'barang_id' => ['required', 'exists:barang,id'],
            'nama_supplier' => ['required', 'string', 'max:150'],
            'jumlah_masuk' => ['required', 'integer', 'min:1'],
            'harga_beli_satuan' => ['required', 'integer', 'min:0'],
            'tanggal_masuk' => ['required', 'date'],
            'tanggal_expired' => ['nullable', 'date'],
        ], [
            'barang_id.required' => 'Pilih barang yang akan di-restock.',
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'jumlah_masuk.min' => 'Jumlah masuk minimal 1.',
        ]);

        DB::transaction(function () use ($validated) {
            BarangMasuk::create([
                'barang_id' => $validated['barang_id'],
                'user_id' => Auth::id(),
                'nama_supplier' => $validated['nama_supplier'],
                'jumlah_masuk' => $validated['jumlah_masuk'],
                'harga_beli_satuan' => $validated['harga_beli_satuan'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
            ]);

            $barang = Barang::where('id', $validated['barang_id'])->lockForUpdate()->firstOrFail();
            $barang->stok += $validated['jumlah_masuk'];
            $barang->harga_beli = $validated['harga_beli_satuan'];
            if (! empty($validated['tanggal_expired'])) {
                $barang->tanggal_expired = $validated['tanggal_expired'];
            }
            $barang->save();
        });

        return redirect()->route('admin.barang_masuk.index')
            ->with('success', 'Barang masuk berhasil dicatat. Stok & harga beli otomatis diperbarui.');
    }
}
