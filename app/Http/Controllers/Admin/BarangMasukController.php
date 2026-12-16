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
            'nama_supplier' => ['required', 'string', 'max:150'],
            'tanggal_masuk' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'exists:barang,id'],
            'items.*.jumlah_masuk' => ['required', 'integer', 'min:1'],
            'items.*.harga_beli_satuan' => ['required', 'integer', 'min:0'],
            'items.*.tanggal_expired' => ['nullable', 'date'],
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'items.required' => 'Minimal pilih 1 barang untuk di-restock.',
            'items.*.barang_id.required' => 'Pilih barang pada setiap baris.',
            'items.*.jumlah_masuk.min' => 'Jumlah masuk minimal 1.',
        ]);

        $jumlahItem = count($validated['items']);

        DB::transaction(function () use ($validated) {
            foreach ($validated['items'] as $item) {
                BarangMasuk::create([
                    'barang_id' => $item['barang_id'],
                    'user_id' => Auth::id(),
                    'nama_supplier' => $validated['nama_supplier'],
                    'jumlah_masuk' => $item['jumlah_masuk'],
                    'harga_beli_satuan' => $item['harga_beli_satuan'],
                    'tanggal_masuk' => $validated['tanggal_masuk'],
                ]);

                $barang = Barang::where('id', $item['barang_id'])->lockForUpdate()->firstOrFail();
                $barang->stok += (int) $item['jumlah_masuk'];
                $barang->harga_beli = (int) $item['harga_beli_satuan'];
                if (! empty($item['tanggal_expired'])) {
                    $barang->tanggal_expired = $item['tanggal_expired'];
                }
                $barang->save();
            }
        });

        return redirect()->route('admin.barang_masuk.index')
            ->with('success', "{$jumlahItem} data barang masuk berhasil dicatat. Stok & harga beli otomatis diperbarui.");
    }
}
