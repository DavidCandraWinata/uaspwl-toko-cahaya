<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Diskon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiskonController extends Controller
{
    public function index(): View
    {
        $diskonList = Diskon::with('barang')->orderByDesc('id')->paginate(10);
        $barangList = Barang::orderBy('nama_barang')->get();

        return view('admin.diskon.index', compact('diskonList', 'barangList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => ['nullable', 'exists:barang,id'],
            'nama_promo' => ['required', 'string', 'max:150'],
            'tipe' => ['required', 'in:persen,nominal'],
            'nilai_diskon' => ['required', 'integer', 'min:1'],
            'minimal_qty' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        if ($validated['tipe'] === 'persen' && $validated['nilai_diskon'] > 100) {
            return back()->withErrors(['nilai_diskon' => 'Diskon persen maksimal 100%.'])->withInput();
        }

        Diskon::create($validated);

        return redirect()->route('admin.diskon.index')->with('success', 'Promo diskon berhasil ditambahkan.');
    }

    public function update(Request $request, Diskon $diskon): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => ['nullable', 'exists:barang,id'],
            'nama_promo' => ['required', 'string', 'max:150'],
            'tipe' => ['required', 'in:persen,nominal'],
            'nilai_diskon' => ['required', 'integer', 'min:1'],
            'minimal_qty' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        if ($validated['tipe'] === 'persen' && $validated['nilai_diskon'] > 100) {
            return back()->withErrors(['nilai_diskon' => 'Diskon persen maksimal 100%.'])->withInput();
        }

        $diskon->update($validated);

        return redirect()->route('admin.diskon.index')->with('success', 'Promo diskon berhasil diperbarui.');
    }

    public function destroy(Diskon $diskon): RedirectResponse
    {
        $diskon->delete();

        return redirect()->route('admin.diskon.index')->with('success', 'Promo diskon berhasil dihapus.');
    }
}
