@extends('layouts.app')

@section('title', 'Barang Masuk (Restock)')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800">Barang Masuk (Restock)</h1>
        <p class="text-sm text-slate-500 mt-0.5">Catat belanja dari supplier (bisa lebih dari 1 barang sekaligus) — stok &amp; harga beli otomatis ter-update</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Catat Barang Masuk (Multi-Item) -->
        <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
            <h2 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-truck-ramp-box text-[#15803D]"></i>
                <span>Form Restock Multi-Barang</span>
            </h2>

            <form action="{{ route('admin.barang_masuk.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Nama Supplier</label>
                        <input type="text" name="nama_supplier" required placeholder="Contoh: Agen Sembako Jaya"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" required value="{{ date('Y-m-d') }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>

                <!-- Daftar Baris Barang -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Daftar Barang yang Di-Restock</span>
                        <button type="button" onclick="addRestockRow()"
                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[#15803D] text-xs font-bold transition">
                            <i class="fa-solid fa-plus"></i>
                            <span>Tambah Barang</span>
                        </button>
                    </div>

                    <div id="restockRows" class="space-y-3"></div>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white font-bold text-sm shadow-sm transition">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i>
                    <span>Simpan Semua Barang Masuk</span>
                </button>
            </form>
        </div>

        <!-- Tabel Riwayat Barang Masuk -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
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
@php
    $barangOptionsJs = $barangList->map(fn ($b) => [
        'id' => $b->id,
        'nama' => $b->nama_barang,
        'stok' => $b->stok,
        'harga_beli' => $b->harga_beli,
    ])->values();
@endphp
<script>
    const barangOptions = @json($barangOptionsJs);
    const defaultSelectedId = @json($selectedBarangId);
    let rowIndex = 0;

    function buildOptionsHtml(selectedId = '') {
        let html = '<option value="">-- Pilih Barang --</option>';
        barangOptions.forEach(b => {
            const sel = String(b.id) === String(selectedId) ? 'selected' : '';
            html += `<option value="${b.id}" data-beli="${b.harga_beli}" ${sel}>${b.nama} (Stok: ${b.stok})</option>`;
        });
        return html;
    }

    function addRestockRow(preselectId = '') {
        const idx = rowIndex++;
        const container = document.getElementById('restockRows');
        const row = document.createElement('div');
        row.className = 'restock-row p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5 relative';
        row.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold text-[#064E3B]">Item #${container.children.length + 1}</span>
                <button type="button" onclick="removeRestockRow(this)"
                        class="btn-remove text-xs font-bold text-red-500 hover:text-red-700">
                    <i class="fa-solid fa-trash-can mr-0.5"></i> Hapus
                </button>
            </div>
            <div>
                <select name="items[${idx}][barang_id]" required onchange="onBarangChange(this)"
                        class="barang-select w-full px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
                    ${buildOptionsHtml(preselectId)}
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Jumlah Masuk</label>
                    <input type="number" name="items[${idx}][jumlah_masuk]" required min="1" placeholder="10"
                           class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Harga Beli / Unit</label>
                    <input type="number" name="items[${idx}][harga_beli_satuan]" required min="0" placeholder="15000"
                           class="harga-beli-input w-full px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm">
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Tanggal Expired Baru (opsional)</label>
                <input type="date" name="items[${idx}][tanggal_expired]"
                       class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm">
            </div>
        `;
        container.appendChild(row);
        onBarangChange(row.querySelector('.barang-select'));
        updateRowControls();
    }

    function onBarangChange(selectEl) {
        const opt = selectEl.options[selectEl.selectedIndex];
        const beliInput = selectEl.closest('.restock-row').querySelector('.harga-beli-input');
        if (opt && opt.dataset.beli !== undefined && opt.value !== '') {
            beliInput.value = opt.dataset.beli;
        }
    }

    function removeRestockRow(btn) {
        const container = document.getElementById('restockRows');
        if (container.children.length <= 1) return;
        btn.closest('.restock-row').remove();
        updateRowControls();
    }

    function updateRowControls() {
        const rows = document.querySelectorAll('#restockRows .restock-row');
        rows.forEach((r, i) => {
            r.querySelector('span').textContent = `Item #${i + 1}`;
            r.querySelector('.btn-remove').classList.toggle('hidden', rows.length <= 1);
        });
    }

    // Inisialisasi 1 baris pertama (auto-select jika dari tombol "Restock Sekarang")
    addRestockRow(defaultSelectedId || '');
</script>
@endpush
