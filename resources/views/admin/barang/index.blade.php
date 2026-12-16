@extends('layouts.app')

@section('title', 'Etalase & Kelola Barang')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">Etalase &amp; Data Barang</h1>
            <p class="text-sm text-slate-500 mt-0.5">Klik kartu produk untuk melihat detail lengkap, promo aktif, atau edit cepat</p>
        </div>
        <button onclick="openCreateModal()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold shadow-sm transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Barang</span>
        </button>
    </div>

    <!-- Search & Filter Kategori -->
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-4">
        <form action="{{ route('admin.barang.index') }}" method="GET" class="flex flex-wrap gap-2 max-w-xl">
            @if ($kategoriId)
                <input type="hidden" name="kategori_id" value="{{ $kategoriId }}">
            @endif
            <div class="relative flex-1 min-w-[220px]">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="catalogSearch" name="search" value="{{ $search }}" placeholder="Cari nama barang lalu tekan Enter..."
                       class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D] focus:bg-white transition">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold transition">
                Cari
            </button>
            @if ($search || $kategoriId)
                <a href="{{ route('admin.barang.index') }}" class="px-4 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold transition">
                    Reset
                </a>
            @endif
        </form>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.barang.index') }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ empty($kategoriId) ? 'bg-[#15803D] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua
            </a>
            @foreach ($kategoriList as $kat)
                <a href="{{ route('admin.barang.index', ['kategori_id' => $kat->id]) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition {{ (string) $kategoriId === (string) $kat->id ? 'bg-[#15803D] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $kat->nama_kategori }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Grid Card E-Commerce Responsif Otomatis (Auto-Fill saat layar lebar / zoom out) -->
    <div id="catalogGrid" class="grid grid-cols-[repeat(auto-fill,minmax(175px,1fr))] gap-4">
        @foreach ($barang as $item)
            @php
                $isLowStock = $item->stok <= $item->stok_minimal;
                $expStatus = $item->statusExpired();
                $detailPayload = [
                    'id' => $item->id,
                    'kategori_id' => $item->kategori_id,
                    'nama_barang' => $item->nama_barang,
                    'kategori' => $item->kategori->nama_kategori ?? '-',
                    'harga' => $item->harga,
                    'harga_beli' => $item->harga_beli,
                    'stok' => $item->stok,
                    'stok_minimal' => $item->stok_minimal,
                    'tanggal_expired' => $item->tanggal_expired ? $item->tanggal_expired->format('Y-m-d') : '',
                    'tanggal_expired_label' => $item->tanggal_expired ? $item->tanggal_expired->format('d/m/Y') : 'Tidak ada',
                    'exp_status' => $expStatus,
                    'gambar' => $item->gambar ? asset('storage/' . $item->gambar) : null,
                    'ikon' => $item->kategori->ikon ?? 'fa-solid fa-box',
                ];
            @endphp
            <div class="catalog-card group bg-white rounded-2xl border border-slate-100 shadow-sm hover:-translate-y-1.5 hover:shadow-xl transition-all duration-300 overflow-hidden cursor-pointer flex flex-col"
                 data-name="{{ strtolower($item->nama_barang) }}"
                 data-cat="{{ $item->kategori_id }}"
                 onclick='openDetailModal(@json($detailPayload))'>
                <!-- Image + Badges -->
                <div class="relative h-32 bg-white flex items-center justify-center overflow-hidden border-b border-slate-100 p-2">
                    @if ($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}"
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                    @else
                        <i class="{{ $item->kategori->ikon ?? 'fa-solid fa-box' }} text-4xl text-[#15803D]/60 group-hover:scale-110 transition-transform duration-300"></i>
                    @endif

                    <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                        @if ($isLowStock)
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold bg-red-500 text-white shadow-sm">
                                Stok Menipis
                            </span>
                        @endif
                        @if ($expStatus === 'expired')
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold bg-rose-700 text-white shadow-sm">
                                Expired
                            </span>
                        @elseif ($expStatus === 'hampir_expired')
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold bg-orange-500 text-white shadow-sm">
                                Hampir Expired
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Content -->
                <div class="p-3.5 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </span>
                        <h3 class="text-sm font-bold text-slate-800 mt-1.5 line-clamp-2 leading-snug">{{ $item->nama_barang }}</h3>
                    </div>
                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-end justify-between">
                        <div>
                            <p class="text-[10px] text-slate-400">Harga Jual</p>
                            <p class="text-sm font-extrabold text-[#15803D]">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-slate-400">Stok</p>
                            <span class="text-xs font-extrabold {{ $isLowStock ? 'text-red-600' : 'text-slate-700' }}">{{ $item->stok }} pcs</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Detail Barang (Admin) -->
<div id="detailModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-800">Detail Barang</h3>
            <button onclick="closeModal('detailModal')" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center gap-4">
                <div id="detailThumb" class="w-20 h-20 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden shrink-0"></div>
                <div>
                    <span id="detailKat" class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md"></span>
                    <h4 id="detailNama" class="text-xl font-extrabold text-slate-800 mt-1"></h4>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm bg-slate-50 p-4 rounded-xl">
                <div><span class="text-xs text-slate-400 block">Harga Jual</span><strong id="detailHarga" class="text-[#15803D] text-base"></strong></div>
                <div><span class="text-xs text-slate-400 block">Harga Beli (Modal)</span><strong id="detailBeli" class="text-slate-700 text-base"></strong></div>
                <div><span class="text-xs text-slate-400 block">Stok Saat Ini</span><strong id="detailStok" class="text-slate-800"></strong></div>
                <div><span class="text-xs text-slate-400 block">Stok Minimal</span><strong id="detailStokMin" class="text-slate-800"></strong></div>
                <div class="col-span-2"><span class="text-xs text-slate-400 block">Tanggal Expired</span><strong id="detailExp" class="text-slate-800"></strong></div>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <form id="detailDeleteForm" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-sm font-bold transition">
                        <i class="fa-solid fa-trash mr-1"></i> Hapus
                    </button>
                </form>
                <div class="flex gap-2">
                    <button type="button" onclick="closeModal('detailModal')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Tutup</button>
                    <button type="button" id="detailEditBtn" class="px-5 py-2 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold">
                        <i class="fa-solid fa-pen-to-square mr-1"></i> Edit Barang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Barang -->
<div id="createModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-800">Tambah Barang Baru</h3>
            <button onclick="closeModal('createModal')" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Barang</label>
                <input type="text" name="nama_barang" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori</label>
                <select name="kategori_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga Beli / Modal (Rp)</label>
                    <input type="number" name="harga_beli" required min="0" value="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga Jual (Rp)</label>
                    <input type="number" name="harga" required min="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Stok Awal</label>
                    <input type="number" name="stok" required min="0" value="10" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Stok Minimal</label>
                    <input type="number" name="stok_minimal" required min="0" value="5" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Expired <span class="text-xs font-normal text-slate-400">(opsional, kosongkan jika tidak ada)</span></label>
                <input type="date" name="tanggal_expired" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Foto Produk (opsional)</label>
                <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-slate-500">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('createModal')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Barang -->
<div id="editModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-800">Edit Data Barang</h3>
            <button onclick="closeModal('editModal')" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Barang</label>
                <input type="text" id="editNama" name="nama_barang" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori</label>
                <select id="editKategori" name="kategori_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga Beli (Rp)</label>
                    <input type="number" id="editHargaBeli" name="harga_beli" required min="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga Jual (Rp)</label>
                    <input type="number" id="editHarga" name="harga" required min="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Stok</label>
                    <input type="number" id="editStok" name="stok" required min="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Stok Minimal</label>
                    <input type="number" id="editStokMin" name="stok_minimal" required min="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Expired <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                <input type="date" id="editExpired" name="tanggal_expired" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ganti Foto (opsional)</label>
                <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-slate-500">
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
    let currentCat = 'all';
    function formatRp(v) { return 'Rp ' + Number(v || 0).toLocaleString('id-ID'); }

    function selectCat(catId, btn) {
        currentCat = catId;
        document.querySelectorAll('.cat-btn').forEach(b => b.className = 'cat-btn px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition');
        btn.className = 'cat-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#15803D] text-white shadow-sm transition';
        filterCatalog();
    }

    function filterCatalog() {
        const kw = document.getElementById('catalogSearch').value.toLowerCase().trim();
        document.querySelectorAll('.catalog-card').forEach(card => {
            const matchName = card.dataset.name.includes(kw);
            const matchCat = currentCat === 'all' || String(card.dataset.cat) === String(currentCat);
            card.style.display = (matchName && matchCat) ? '' : 'none';
        });
    }

    function openDetailModal(item) {
        const thumb = document.getElementById('detailThumb');
        thumb.innerHTML = item.gambar
            ? `<img src="${item.gambar}" class="w-full h-full object-contain p-1 bg-white">`
            : `<i class="${item.ikon} text-3xl text-[#15803D]"></i>`;
        document.getElementById('detailKat').textContent = item.kategori;
        document.getElementById('detailNama').textContent = item.nama_barang;
        document.getElementById('detailHarga').textContent = formatRp(item.harga);
        document.getElementById('detailBeli').textContent = formatRp(item.harga_beli);
        document.getElementById('detailStok').textContent = item.stok + ' pcs';
        document.getElementById('detailStokMin').textContent = item.stok_minimal + ' pcs';
        document.getElementById('detailExp').textContent = item.tanggal_expired_label || 'Tidak ada';

        document.getElementById('detailDeleteForm').action = `/admin/barang/${item.id}`;
        document.getElementById('detailEditBtn').onclick = () => {
            closeModal('detailModal');
            openEditModal(item);
        };
        document.getElementById('detailModal').classList.remove('hidden');
    }

    function openCreateModal() { document.getElementById('createModal').classList.remove('hidden'); }

    function openEditModal(item) {
        document.getElementById('editForm').action = `/admin/barang/${item.id}`;
        document.getElementById('editNama').value = item.nama_barang;
        document.getElementById('editKategori').value = item.kategori_id;
        document.getElementById('editHarga').value = item.harga;
        document.getElementById('editHargaBeli').value = item.harga_beli;
        document.getElementById('editStok').value = item.stok;
        document.getElementById('editStokMin').value = item.stok_minimal;
        document.getElementById('editExpired').value = item.tanggal_expired || '';
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
</script>
@endpush
