@extends('layouts.app')

@section('title', 'Kelola Promo & Diskon')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">Promo &amp; Diskon</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola diskon per item maupun diskon grosir otomatis saat transaksi</p>
        </div>
        <button onclick="openCreateModal()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold shadow-sm transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Promo</span>
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5 w-14">No</th>
                        <th class="px-6 py-3.5">Nama Promo</th>
                        <th class="px-6 py-3.5">Target Barang</th>
                        <th class="px-6 py-3.5">Nilai Diskon</th>
                        <th class="px-6 py-3.5 text-center">Min. Qty</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($diskonList as $index => $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4 text-slate-500">{{ $diskonList->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $item->nama_promo }}</td>
                            <td class="px-6 py-4">
                                @if ($item->barang)
                                    <span class="font-medium text-slate-700">{{ $item->barang->nama_barang }}</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">Semua Barang (Umum)</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-[#15803D]">
                                {{ $item->tipe === 'persen' ? $item->nilai_diskon . '%' : 'Rp ' . number_format($item->nilai_diskon, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-slate-700">{{ $item->minimal_qty }} pcs</td>
                            <td class="px-6 py-4 text-center">
                                @if ($item->status === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button"
                                            onclick='openEditModal(@json($item))'
                                            class="w-9 h-9 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form action="{{ route('admin.diskon.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus promo {{ addslashes($item->nama_promo) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-9 h-9 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 flex items-center justify-center transition">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">Belum ada promo diskon.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($diskonList->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">{{ $diskonList->links() }}</div>
        @endif
    </div>
</div>

<!-- Modal Tambah Diskon -->
<div id="createModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-800">Tambah Promo Diskon</h3>
            <button onclick="closeModal('createModal')" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <form action="{{ route('admin.diskon.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Promo</label>
                <input type="text" name="nama_promo" required placeholder="Contoh: Grosir Indomie Beli 5"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Target Barang</label>
                <select name="barang_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
                    <option value="">-- Semua Barang (Diskon Umum) --</option>
                    @foreach ($barangList as $b)
                        <option value="{{ $b->id }}">{{ $b->nama_barang }} (Rp {{ number_format($b->harga, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tipe Diskon</label>
                    <select name="tipe" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="persen">Persen (%)</option>
                        <option value="nominal">Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nilai Diskon</label>
                    <input type="number" name="nilai_diskon" required min="1" placeholder="Contoh: 10 atau 1000"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Minimal Qty</label>
                    <input type="number" name="minimal_qty" required min="1" value="1"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status</label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('createModal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Diskon -->
<div id="editModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-800">Edit Promo Diskon</h3>
            <button onclick="closeModal('editModal')" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <form id="editForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Promo</label>
                <input type="text" id="editNama" name="nama_promo" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Target Barang</label>
                <select id="editBarang" name="barang_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    <option value="">-- Semua Barang (Diskon Umum) --</option>
                    @foreach ($barangList as $b)
                        <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tipe Diskon</label>
                    <select id="editTipe" name="tipe" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="persen">Persen (%)</option>
                        <option value="nominal">Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nilai Diskon</label>
                    <input type="number" id="editNilai" name="nilai_diskon" required min="1" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Minimal Qty</label>
                    <input type="number" id="editMinQty" name="minimal_qty" required min="1" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status</label>
                    <select id="editStatus" name="status" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('editModal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openCreateModal() { document.getElementById('createModal').classList.remove('hidden'); }
    function openEditModal(item) {
        document.getElementById('editForm').action = `/admin/diskon/${item.id}`;
        document.getElementById('editNama').value = item.nama_promo;
        document.getElementById('editBarang').value = item.barang_id ?? '';
        document.getElementById('editTipe').value = item.tipe;
        document.getElementById('editNilai').value = item.nilai_diskon;
        document.getElementById('editMinQty').value = item.minimal_qty;
        document.getElementById('editStatus').value = item.status;
        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
</script>
@endpush
