<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\Diskon;
use App\Models\Kategori;
use App\Models\Penjualan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $barangList = Barang::with(['kategori', 'diskonAktif'])->orderBy('nama_barang')->get();
        $diskonAktif = Diskon::where('status', 'aktif')->get();

        return view('kasir.pos', compact('kategoriList', 'barangList', 'diskonAktif'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'exists:barang,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'status_bayar' => ['required', 'in:lunas,kasbon'],
            'nama_pelanggan' => ['nullable', 'string', 'max:150'],
            'bayar' => ['nullable', 'integer', 'min:0'],
        ], [
            'items.required' => 'Keranjang belanja tidak boleh kosong.',
            'items.min' => 'Minimal pilih 1 barang untuk transaksi.',
        ]);

        if ($validated['status_bayar'] === 'kasbon' && empty(trim((string) ($validated['nama_pelanggan'] ?? '')))) {
            throw ValidationException::withMessages([
                'nama_pelanggan' => 'Nama pelanggan wajib diisi untuk transaksi Kasbon.',
            ]);
        }

        $penjualan = DB::transaction(function () use ($validated) {
            $activeDiscounts = Diskon::where('status', 'aktif')->get();
            $totalHarga = 0;
            $totalDiskon = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $barang = Barang::where('id', $item['barang_id'])->lockForUpdate()->firstOrFail();

                if ($item['jumlah'] > $barang->stok) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$barang->nama_barang} tidak mencukupi (tersisa {$barang->stok}).",
                    ]);
                }

                // Cari diskon terbaik yang berlaku (spesifik barang atau umum)
                $bestDiskonPerUnit = 0;
                foreach ($activeDiscounts as $diskon) {
                    if ($diskon->barang_id === null || (int) $diskon->barang_id === (int) $barang->id) {
                        $potongan = $diskon->hitungPotonganPerUnit((int) $barang->harga, (int) $item['jumlah']);
                        if ($potongan > $bestDiskonPerUnit) {
                            $bestDiskonPerUnit = $potongan;
                        }
                    }
                }

                $hargaSetelahDiskon = max(0, (int) $barang->harga - $bestDiskonPerUnit);
                $subtotal = $hargaSetelahDiskon * (int) $item['jumlah'];
                $totalHarga += $subtotal;
                $totalDiskon += ($bestDiskonPerUnit * (int) $item['jumlah']);

                $preparedItems[] = [
                    'barang' => $barang,
                    'jumlah' => (int) $item['jumlah'],
                    'harga_satuan' => (int) $barang->harga,
                    'harga_beli_saat_transaksi' => (int) $barang->harga_beli,
                    'harga_jual_saat_transaksi' => (int) $barang->harga,
                    'diskon_item' => $bestDiskonPerUnit,
                    'subtotal' => $subtotal,
                ];
            }

            $isKasbon = $validated['status_bayar'] === 'kasbon';
            $bayar = $isKasbon ? 0 : (int) ($validated['bayar'] ?? 0);

            if (! $isKasbon && $bayar < $totalHarga) {
                throw ValidationException::withMessages([
                    'bayar' => 'Uang bayar kurang dari total belanja (Rp ' . number_format($totalHarga, 0, ',', '.') . ').',
                ]);
            }

            $kembalian = $isKasbon ? 0 : ($bayar - $totalHarga);
            $todayCount = Penjualan::whereDate('tanggal_penjualan', today())->count() + 1;
            $kodeTransaksi = 'TRX-' . now()->format('Ymd') . '-' . str_pad((string) $todayCount, 4, '0', STR_PAD_LEFT) . rand(10, 99);

            $penjualan = Penjualan::create([
                'kode_transaksi' => $kodeTransaksi,
                'user_id' => Auth::id(),
                'nama_pelanggan' => ! empty(trim((string) ($validated['nama_pelanggan'] ?? ''))) ? trim((string) $validated['nama_pelanggan']) : null,
                'tanggal_penjualan' => now(),
                'total_harga' => $totalHarga,
                'total_diskon' => $totalDiskon,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'status_bayar' => $validated['status_bayar'],
                'tanggal_lunas' => $isKasbon ? null : now()->toDateString(),
            ]);

            foreach ($preparedItems as $row) {
                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'barang_id' => $row['barang']->id,
                    'jumlah' => $row['jumlah'],
                    'harga_satuan' => $row['harga_satuan'],
                    'harga_beli_saat_transaksi' => $row['harga_beli_saat_transaksi'],
                    'harga_jual_saat_transaksi' => $row['harga_jual_saat_transaksi'],
                    'diskon_item' => $row['diskon_item'],
                    'subtotal' => $row['subtotal'],
                ]);

                $row['barang']->decrement('stok', $row['jumlah']);
            }

            return $penjualan;
        });

        return response()->json([
            'message' => $penjualan->status_bayar === 'kasbon'
                ? "Transaksi Kasbon atas nama {$penjualan->nama_pelanggan} berhasil disimpan ({$penjualan->kode_transaksi})."
                : "Transaksi berhasil disimpan ({$penjualan->kode_transaksi}).",
            'kode_transaksi' => $penjualan->kode_transaksi,
            'redirect_url' => route('kasir.struk', $penjualan),
        ]);
    }

    public function struk(Penjualan $penjualan): View
    {
        $penjualan->load(['user', 'detailPenjualan.barang']);

        return view('kasir.struk', compact('penjualan'));
    }
}
