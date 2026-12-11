@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800">Riwayat Transaksi</h1>
        <p class="text-sm text-slate-500 mt-0.5">Daftar hasil transaksi penjualan, status Lunas/Kasbon, dan cetak ulang struk</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <form action="{{ route('kasir.riwayat') }}" method="GET" class="flex gap-2 max-w-md">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode transaksi..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold transition">
                    Cari
                </button>
                @if ($search)
                    <a href="{{ route('kasir.riwayat') }}" class="px-3 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-5 py-3.5">Kode Transaksi</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-right">Total</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksi as $index => $trx)
                        @php
                            $itemsJson = $trx->detailPenjualan->map(fn ($d) => [
                                'nama' => $d->barang->nama_barang ?? 'Barang',
                                'jumlah' => $d->jumlah,
                                'harga_satuan' => $d->harga_satuan,
                                'subtotal' => $d->subtotal,
                            ])->values();
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 text-slate-500">{{ $transaksi->firstItem() + $index }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-800">{{ $trx->kode_transaksi }}</p>
                                @if ($trx->nama_pelanggan)
                                    <p class="text-xs text-slate-500">Pelanggan: {{ $trx->nama_pelanggan }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $trx->tanggal_penjualan->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 text-center">
                                @if ($trx->status_bayar === 'kasbon')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Kasbon</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Lunas</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right font-bold text-[#15803D]">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button"
                                            onclick='openDetailModal(@json($trx->kode_transaksi), @json($trx->tanggal_penjualan->format("d/m/Y H:i")), @json($trx->status_bayar), @json($trx->nama_pelanggan), {{ $trx->total_harga }}, {{ $trx->bayar }}, {{ $trx->kembalian }}, @json($itemsJson))'
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>Detail</span>
                                    </button>
                                    <a href="{{ route('kasir.struk', $trx) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[#15803D] text-xs font-bold transition">
                                        <i class="fa-solid fa-print"></i>
                                        <span>Struk</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksi->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Detail Transaksi -->
<div id="detailModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800">Detail Transaksi</h3>
                <p id="modalKode" class="text-xs text-slate-500 mt-0.5"></p>
            </div>
            <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div class="space-y-1 text-xs text-slate-500">
                <div class="flex justify-between">
                    <span>Tanggal Transaksi</span>
                    <span id="modalTanggal" class="font-semibold text-slate-700"></span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Status Pembayaran</span>
                    <span id="modalStatus"></span>
                </div>
                <div id="modalPelangganRow" class="hidden flex justify-between">
                    <span>Nama Pelanggan</span>
                    <span id="modalPelanggan" class="font-semibold text-slate-700"></span>
                </div>
            </div>

            <div id="modalItems" class="divide-y divide-slate-100 border-y border-slate-100 py-2 max-h-60 overflow-y-auto space-y-2"></div>

            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between font-bold text-slate-800">
                    <span>Total Harga</span>
                    <span id="modalTotal" class="text-[#15803D]"></span>
                </div>
                <div class="flex justify-between text-xs text-slate-600">
                    <span>Bayar</span>
                    <span id="modalBayar"></span>
                </div>
                <div class="flex justify-between text-xs font-semibold text-slate-700">
                    <span>Kembalian</span>
                    <span id="modalKembalian"></span>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" onclick="closeDetailModal()"
                        class="px-5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function formatRp(val) {
        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    }

    function openDetailModal(kode, tanggal, status, pelanggan, total, bayar, kembalian, items) {
        document.getElementById('modalKode').textContent = kode;
        document.getElementById('modalTanggal').textContent = tanggal;
        document.getElementById('modalStatus').innerHTML = status === 'kasbon'
            ? '<span class="px-2 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800">Kasbon</span>'
            : '<span class="px-2 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-700">Lunas</span>';

        const pRow = document.getElementById('modalPelangganRow');
        if (pelanggan) {
            document.getElementById('modalPelanggan').textContent = pelanggan;
            pRow.classList.remove('hidden');
        } else {
            pRow.classList.add('hidden');
        }

        document.getElementById('modalTotal').textContent = formatRp(total);
        document.getElementById('modalBayar').textContent = formatRp(bayar);
        document.getElementById('modalKembalian').textContent = formatRp(kembalian);

        const list = document.getElementById('modalItems');
        list.innerHTML = items.map(item => `
            <div class="pt-2 first:pt-0 flex items-center justify-between text-sm">
                <div>
                    <p class="font-semibold text-slate-800">${item.nama}</p>
                    <p class="text-xs text-slate-500">${item.jumlah} &times; ${formatRp(item.harga_satuan)}</p>
                </div>
                <span class="font-bold text-slate-800">${formatRp(item.subtotal)}</span>
            </div>
        `).join('');

        document.getElementById('detailModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }
</script>
@endpush
