@extends('layouts.app')

@section('title', 'Kelola Data Kasir')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">Kelola Data Kasir</h1>
            <p class="text-sm text-slate-500 mt-0.5">Daftar akun kasir yang terdaftar di sistem Toko Cahaya</p>
        </div>
        <button onclick="openCreateModal()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold shadow-sm transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kasir</span>
        </button>
    </div>

    <!-- Card Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <!-- Search -->
        <div class="p-5 border-b border-slate-100">
            <form action="{{ route('admin.kasir.index') }}" method="GET" class="flex gap-2 max-w-md">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari username / nama kasir..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
                    Cari
                </button>
                @if ($search)
                    <a href="{{ route('admin.kasir.index') }}" class="px-3 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Table (REVISI: Tanpa Email & Tanpa Status) -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5 w-20">No</th>
                        <th class="px-6 py-3.5">Username / Nama Kasir</th>
                        <th class="px-6 py-3.5 w-40 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($kasir as $index => $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 font-medium text-slate-500">{{ $kasir->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-emerald-100 text-[#15803D] font-bold text-xs uppercase flex items-center justify-center">
                                        {{ strtoupper(substr($item->name, 0, 2)) }}
                                    </div>
                                    <span class="font-semibold text-slate-800">{{ $item->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button"
                                            onclick="openEditModal({{ $item->id }}, '{{ addslashes($item->name) }}')"
                                            class="w-9 h-9 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition"
                                            title="Edit Kasir">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form action="{{ route('admin.kasir.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun kasir {{ addslashes($item->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-9 h-9 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 flex items-center justify-center transition"
                                                title="Hapus Kasir">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-slate-400">
                                Belum ada data kasir.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kasir->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $kasir->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Kasir -->
<div id="createModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-800">Tambah Kasir Baru</h3>
            <button onclick="closeModal('createModal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <form action="{{ route('admin.kasir.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Username / Nama Kasir</label>
                <input type="text" name="name" required placeholder="Contoh: kasir3"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('createModal')"
                        class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kasir -->
<div id="editModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-800">Edit Data Kasir</h3>
            <button onclick="closeModal('editModal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <form id="editForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Username / Nama Kasir</label>
                <input type="text" id="editName" name="name" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password Baru <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tidak ingin mengubah"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('editModal')"
                        class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold">
                    Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
    }

    function openEditModal(id, name) {
        document.getElementById('editForm').action = `/admin/kasir/${id}`;
        document.getElementById('editName').value = name;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>
@endpush
