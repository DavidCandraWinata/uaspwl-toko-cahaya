@extends('layouts.app')

@section('title', 'Laporan Penjualan & Laba')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800">Laporan Penjualan, Laba &amp; Barang Terlaris</h1>
        <p class="text-sm text-slate-500 mt-0.5">Rekap penjualan, modal, laba bersih, dan daftar barang terlaris berdasarkan rentang tanggal</p>
    </div>

    <!-- Filter Rentang Tanggal -->
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                       class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ $endDate }}"
                       class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
            </div>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold transition">
                Terapkan Filter
            </button>
        </form>
    </div>

    <!-- 4 Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Total Penjualan</p>
            <h3 class="text-xl font-extrabold text-slate-800 mt-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Total Modal (Harga Beli)</p>
            <h3 class="text-xl font-extrabold text-slate-800 mt-1">Rp {{ number_format($totalModal, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-sm">
            <p class="text-xs font-medium text-emerald-700">Total Laba Bersih</p>
            <h3 class="text-xl font-extrabold text-[#15803D] mt-1">Rp {{ number_format($totalLaba, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Total Transaksi</p>
            <h3 class="text-xl font-extrabold text-slate-800 mt-1">{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Tabel Rekap -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-800">Rekap Harian Penjualan &amp; Laba</h2>
            <span class="text-xs font-medium text-slate-500">
                Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5 text-center">Transaksi</th>
                        <th class="px-6 py-3.5 text-right">Total Penjualan</th>
                        <th class="px-6 py-3.5 text-right">Total Modal</th>
                        <th class="px-6 py-3.5 text-right">Laba Bersih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rekapHarian as $row)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-center text-slate-700">{{ $row->jumlah_transaksi }}</td>
                            <td class="px-6 py-4 text-right font-bold text-slate-800">Rp {{ number_format($row->total_omzet, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right text-slate-600">Rp {{ number_format($row->total_modal, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right font-extrabold text-[#15803D]">Rp {{ number_format($row->total_laba, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">Tidak ada data transaksi pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rekapHarian->count() > 0)
                    <tfoot class="bg-emerald-50/60 font-bold text-slate-800 border-t border-emerald-100">
                        <tr>
                            <td class="px-6 py-3.5">Total Keseluruhan</td>
                            <td class="px-6 py-3.5 text-center">{{ $totalTransaksi }}</td>
                            <td class="px-6 py-3.5 text-right">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5 text-right text-slate-600">Rp {{ number_format($totalModal, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5 text-right text-[#15803D]">Rp {{ number_format($totalLaba, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- Daftar Barang Terlaris -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-800">Daftar Barang Terlaris</h2>
            <span class="text-xs font-medium text-slate-500">Berdasarkan jumlah unit terjual</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5 w-16 text-center">No</th>
                        <th class="px-6 py-3.5">Nama Barang</th>
                        <th class="px-6 py-3.5 text-right">Unit Terjual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($barangTerlaris as $index => $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4 text-center font-semibold text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $item->nama_barang }}</td>
                            <td class="px-6 py-4 text-right font-bold text-[#15803D]">{{ number_format($item->total_terjual, 0, ',', '.') }} unit</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-slate-400">Belum ada barang terjual pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
