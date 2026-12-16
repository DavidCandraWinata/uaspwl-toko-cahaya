@extends('layouts.app')

@section('title', 'Struk Transaksi ' . $penjualan->kode_transaksi)

@section('content')
<div class="max-w-md mx-auto space-y-5">
    <!-- Action Buttons -->
    <div class="no-print flex items-center justify-between gap-3">
        <a href="{{ auth()->user()->isAdmin() ? route('kasbon.index') : route('kasir.pos') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-sm font-bold shadow-sm transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold shadow-sm transition">
            <i class="fa-solid fa-print"></i>
            <span>Cetak Struk</span>
        </button>
    </div>

    <!-- Struk Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 font-mono text-sm text-slate-800">
        <div class="text-center border-b border-dashed border-slate-300 pb-4 mb-4">
            <h2 class="text-xl font-extrabold text-[#064E3B] tracking-tight">TOKO CAHAYA</h2>
            <p class="text-xs text-slate-500 mt-0.5">Sembako • ATK • Galon • Peralatan Masak</p>
            <p class="text-xs text-slate-500">Belanja Mudah, Usaha Maju</p>
        </div>

        <div class="space-y-1 text-xs border-b border-dashed border-slate-300 pb-3 mb-3">
            <div class="flex justify-between">
                <span class="text-slate-500">No. Struk</span>
                <span class="font-bold">{{ $penjualan->kode_transaksi }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Tanggal</span>
                <span>{{ $penjualan->tanggal_penjualan->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Kasir</span>
                <span>{{ $penjualan->user->name ?? '-' }}</span>
            </div>
            @if ($penjualan->nama_pelanggan)
                <div class="flex justify-between">
                    <span class="text-slate-500">Pelanggan</span>
                    <span class="font-bold">{{ $penjualan->nama_pelanggan }}</span>
                </div>
            @endif
            <div class="flex justify-between items-center pt-1">
                <span class="text-slate-500">Status</span>
                @if ($penjualan->status_bayar === 'kasbon')
                    <span class="px-2 py-0.5 rounded font-extrabold bg-amber-100 text-amber-800">KASBON (BELUM LUNAS)</span>
                @else
                    <span class="px-2 py-0.5 rounded font-extrabold bg-emerald-100 text-emerald-800">LUNAS</span>
                @endif
            </div>
            @if ($penjualan->status_bayar === 'lunas' && $penjualan->tanggal_lunas && $penjualan->nama_pelanggan)
                <div class="flex justify-between">
                    <span class="text-slate-500">Tgl. Lunas</span>
                    <span>{{ $penjualan->tanggal_lunas->format('d/m/Y') }}</span>
                </div>
            @endif
        </div>

        <div class="space-y-2.5 border-b border-dashed border-slate-300 pb-3 mb-3">
            @foreach ($penjualan->detailPenjualan as $detail)
                <div>
                    <div class="font-bold text-slate-800">{{ $detail->barang->nama_barang ?? 'Barang' }}</div>
                    <div class="flex justify-between text-xs text-slate-600 mt-0.5">
                        <span>
                            {{ $detail->jumlah }} &times; Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                            @if ($detail->diskon_item > 0)
                                (-Rp {{ number_format($detail->diskon_item * $detail->jumlah, 0, ',', '.') }})
                            @endif
                        </span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="space-y-1.5 text-xs">
            @if ($penjualan->total_diskon > 0)
                <div class="flex justify-between text-amber-700">
                    <span>Total Diskon</span>
                    <span>- Rp {{ number_format($penjualan->total_diskon, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between text-sm font-extrabold text-slate-900">
                <span>TOTAL</span>
                <span>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</span>
            </div>
            @if ($penjualan->status_bayar === 'kasbon')
                <div class="flex justify-between gap-3 text-amber-700 font-bold">
                    <span class="shrink-0">Keterangan</span>
                    <span class="text-right">Dicatat sebagai Kasbon</span>
                </div>
            @else
                <div class="flex justify-between text-slate-600">
                    <span>Tunai / Bayar</span>
                    <span>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-bold text-[#15803D]">
                    <span>Kembalian</span>
                    <span>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <div class="text-center border-t border-dashed border-slate-300 pt-4 mt-5 text-xs text-slate-500">
            <p class="font-bold text-slate-700">Terima kasih telah berbelanja!</p>
            <p class="mt-0.5">Simpan struk ini sebagai bukti transaksi.</p>
        </div>
    </div>
</div>
@endsection
