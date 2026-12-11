@extends('layouts.app')

@section('title', 'Barang Masuk (Restock)')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800">Barang Masuk (Restock)</h1>
        <p class="text-sm text-slate-500 mt-0.5">Catat belanja dari supplier — stok &amp; harga beli barang akan otomatis ter-update</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Catat Barang Masuk -->
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
            <h2 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-truck-ramp-box text-[#15803D]"></i>
                <span>Form Restock Barang</span>
            </h2>
            <form action="{{ route('admin.barang_masuk.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Barang</label>
                    <select name="barang_id" id="barangSelect" required onchange="fillHargaBeli()"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangList as $b)
                            <option value="{{ $b->id }}" data-beli="{{ $b->harga_beli }}" @selected($selectedBarangId == $b->id)>
                                {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Supplier</label>
                    <input type="text" name="nama_supplier" required placeholder="Contoh: Agen Sembako Jaya"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah Masuk</label>
                        <input type="number" name="jumlah_masuk" required min="1" placeholder="20"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga Beli / Unit</label>
                        <input type="number" id="hargaBeliInput" name="harga_beli_satuan" required min="0" placeholder="55000"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" required value="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Expired Baru <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                    <input type="date" name="tanggal_expired"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white font-bold text-sm shadow-sm transition">
                    Simpan Barang Masuk
                </button>
            </form>
        </div>

        <!-- Tabel Riwayat Barang Masuk -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-800">Riwayat Barang Masuk</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-slate-500 bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Barang</th>
                            <th class="px-5 py-3.5">Supplier</th>
                            <th class="px-5 py-3.5 text-center">Qty</th>
                            <th class="px-5 py-3.5 text-right">Harga Beli</th>
                            <th class="px-5 py-3.5">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($riwayat as $row)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 text-slate-600">{{ $row->tanggal_masuk->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5 font-bold text-slate-800">{{ $row->barang->nama_barang ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $row->nama_supplier }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">+{{ $row->jumlah_masuk }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-semibold text-slate-800">Rp {{ number_format($row->harga_beli_satuan, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-slate-500 text-xs">{{ $row->user->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada riwayat barang masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($riwayat->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">{{ $riwayat->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillHargaBeli() {
        const sel = document.getElementById('barangSelect');
        const opt = sel.options[sel.selectedIndex];
        if (opt && opt.dataset.beli) {
            document.getElementById('hargaBeliInput').value = opt.dataset.beli;
        }
    }
    fillHargaBeli();
</script>
@endpush
