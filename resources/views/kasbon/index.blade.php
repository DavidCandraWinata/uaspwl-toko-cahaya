@extends('layouts.app')

@section('title', 'Daftar Kasbon')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">Daftar Kasbon (Piutang)</h1>
            <p class="text-sm text-slate-500 mt-0.5">Pantau transaksi kasbon pelanggan dan lakukan pelunasan dengan cepat</p>
        </div>
        <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 px-4 py-2.5 rounded-2xl">
            <i class="fa-solid fa-hand-holding-dollar text-amber-600 text-xl"></i>
            <div>
                <p class="text-[11px] font-semibold uppercase text-amber-700">Total Piutang Belum Lunas ({{ $jumlahKasbonAktif }})</p>
                <p class="text-lg font-extrabold text-amber-900">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <!-- Tabs & Search -->
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="inline-flex rounded-xl bg-slate-100 p-1">
                <a href="{{ route('kasbon.index', ['status' => 'kasbon']) }}"
                   class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $status === 'kasbon' ? 'bg-[#15803D] text-white shadow-sm' : 'text-slate-600 hover:text-slate-800' }}">
                    Belum Lunas
                </a>
                <a href="{{ route('kasbon.index', ['status' => 'lunas']) }}"
                   class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $status === 'lunas' ? 'bg-[#15803D] text-white shadow-sm' : 'text-slate-600 hover:text-slate-800' }}">
                    Riwayat Lunas
                </a>
            </div>
            <form action="{{ route('kasbon.index') }}" method="GET" class="flex gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama pelanggan / kode..."
                       class="px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Kode Transaksi</th>
                        <th class="px-6 py-3.5">Nama Pelanggan</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5 text-right">Total Tagihan</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($kasbonList as $trx)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $trx->kode_transaksi }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $trx->nama_pelanggan ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $trx->tanggal_penjualan->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 text-right font-extrabold text-slate-800">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">
                                @if ($trx->status_bayar === 'kasbon')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Kasbon</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                        Lunas {{ $trx->tanggal_lunas ? '(' . $trx->tanggal_lunas->format('d/m/Y') . ')' : '' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if ($trx->status_bayar === 'kasbon')
                                        <form action="{{ route('kasbon.lunasi', $trx) }}" method="POST"
                                              onsubmit="return confirm('Tandai kasbon {{ addslashes($trx->nama_pelanggan) }} sebesar Rp {{ number_format($trx->total_harga, 0, ',', '.') }} sebagai LUNAS?')">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#15803D] hover:bg-[#064E3B] text-white text-xs font-bold transition">
                                                <i class="fa-solid fa-check-double"></i>
                                                <span>Lunasi</span>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('kasir.struk', $trx) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                                        <i class="fa-solid fa-print"></i>
                                        <span>Struk</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                {{ $status === 'kasbon' ? 'Tidak ada kasbon yang belum lunas.' : 'Belum ada riwayat pelunasan kasbon.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kasbonList->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">{{ $kasbonList->links() }}</div>
        @endif
    </div>
</div>
@endsection
