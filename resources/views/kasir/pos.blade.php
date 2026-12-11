@extends('layouts.app')

@section('title', 'Point of Sale (POS)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- KIRI (65% -> 8 cols): Katalog Produk -->
    <div class="lg:col-span-8 space-y-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-4">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="posSearch" placeholder="Cari barang dengan cepat..."
                       oninput="filterProducts()"
                       class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/60 text-sm focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D] focus:bg-white transition">
            </div>

            <div class="flex flex-wrap gap-2" id="categoryPills">
                <button type="button" data-cat="all" onclick="selectCategory('all', this)"
                        class="cat-pill px-4 py-2 rounded-xl text-xs font-bold bg-[#15803D] text-white shadow-sm transition">
                    Semua
                </button>
                @foreach ($kategoriList as $kat)
                    <button type="button" data-cat="{{ $kat->id }}" onclick="selectCategory('{{ $kat->id }}', this)"
                            class="cat-pill px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                        {{ $kat->nama_kategori }}
                    </button>
                @endforeach
            </div>
        </div>

        <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach ($barangList as $item)
                @php
                    $hasPromo = $item->diskonAktif->count() > 0;
                    $isLow = $item->stok <= $item->stok_minimal;
                @endphp
                <div class="product-card group relative bg-white rounded-2xl p-4 border border-slate-100 shadow-sm hover:-translate-y-1 hover:shadow-lg hover:border-[#15803D]/40 transition-all duration-200 cursor-pointer flex flex-col justify-between {{ $item->stok <= 0 ? 'opacity-50 pointer-events-none' : '' }}"
                     data-id="{{ $item->id }}"
                     data-name="{{ strtolower($item->nama_barang) }}"
                     data-kategori="{{ $item->kategori_id }}"
                     onclick="addToCart({{ $item->id }}, '{{ addslashes($item->nama_barang) }}', {{ $item->harga }}, {{ $item->stok }})">
                    @if ($hasPromo)
                        <span class="absolute top-2.5 right-2.5 z-10 px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-amber-400 text-amber-950 shadow-xs">
                            Promo
                        </span>
                    @endif
                    <div>
                        <div class="h-28 rounded-xl bg-slate-50 flex items-center justify-center overflow-hidden mb-3 border border-slate-100">
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                            @else
                                <i class="{{ $item->kategori->ikon ?? 'fa-solid fa-box' }} text-4xl text-[#15803D]/70 group-hover:scale-110 transition"></i>
                            @endif
                        </div>
                        <h3 class="text-sm font-bold text-slate-800 line-clamp-2 leading-snug">{{ $item->nama_barang }}</h3>
                    </div>
                    <div class="mt-3 pt-2 border-t border-slate-100">
                        <p class="text-sm font-extrabold text-[#15803D]">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        <p class="text-[11px] font-medium mt-0.5 {{ $isLow ? 'text-red-500 font-bold' : 'text-slate-400' }}">
                            Stok: {{ $item->stok }} {{ $isLow ? '(Menipis)' : '' }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- KANAN (35% -> 4 cols): Keranjang Belanja -->
    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-100 shadow-sm sticky top-6 flex flex-col max-h-[calc(100vh-3rem)]">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-cart-shopping text-[#15803D]"></i>
                <h2 class="text-base font-extrabold text-slate-800">Keranjang Belanja</h2>
            </div>
            <button type="button" onclick="clearCart()" class="text-xs font-bold text-red-500 hover:text-red-700 flex items-center gap-1">
                <i class="fa-regular fa-trash-can"></i>
                <span>Hapus Semua</span>
            </button>
        </div>

        <div id="cartItems" class="flex-1 overflow-y-auto p-5 space-y-3 min-h-[180px]">
            <div class="text-center py-8 text-slate-400 text-sm">
                <i class="fa-solid fa-basket-shopping text-3xl mb-2 opacity-40"></i>
                <p>Belum ada barang dipilih.<br>Klik produk di sebelah kiri.</p>
            </div>
        </div>

        <div class="p-5 border-t border-slate-100 bg-slate-50/70 rounded-b-2xl space-y-3.5">
            <!-- Ringkasan Harga & Diskon -->
            <div class="space-y-1 text-sm">
                <div class="flex justify-between text-slate-500">
                    <span>Total Diskon</span>
                    <span id="diskonDisplay" class="font-bold text-amber-600">- Rp 0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-slate-700">Total Bayar</span>
                    <span id="subtotalDisplay" class="text-xl font-extrabold text-slate-800">Rp 0</span>
                </div>
            </div>

            <!-- Status Bayar: Lunas / Kasbon -->
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Metode / Status Pembayaran</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" id="btnLunas" onclick="setStatusBayar('lunas')"
                            class="py-2 rounded-xl text-xs font-bold bg-[#15803D] text-white transition">
                        Lunas (Tunai)
                    </button>
                    <button type="button" id="btnKasbon" onclick="setStatusBayar('kasbon')"
                            class="py-2 rounded-xl text-xs font-bold bg-slate-200 text-slate-700 hover:bg-amber-100 hover:text-amber-900 transition">
                        Kasbon (Utang)
                    </button>
                </div>
            </div>

            <!-- Nama Pelanggan (Wajib jika Kasbon) -->
            <div id="pelangganWrap" class="hidden">
                <label for="namaPelanggan" class="block text-xs font-bold text-amber-800 mb-1">Nama Pelanggan (Wajib untuk Kasbon)</label>
                <input type="text" id="namaPelanggan" placeholder="Contoh: Ibu Siti"
                       class="w-full px-3.5 py-2 rounded-xl border border-amber-300 bg-amber-50/50 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <!-- Input Uang Bayar & Kembalian (Hanya jika Lunas) -->
            <div id="tunaiWrap" class="space-y-2.5">
                <div>
                    <label for="uangBayar" class="block text-xs font-bold text-slate-600 mb-1">Uang Bayar (Rp)</label>
                    <input type="number" id="uangBayar" min="0" placeholder="Masukkan nominal bayar"
                           oninput="updateTotals()"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D]">
                </div>
                <div class="flex items-center justify-between py-2 px-3.5 rounded-xl bg-emerald-50 border border-emerald-100">
                    <span class="text-sm font-semibold text-slate-700">Kembalian</span>
                    <span id="kembalianDisplay" class="text-lg font-extrabold text-[#15803D]">Rp 0</span>
                </div>
            </div>

            <div id="posError" class="hidden p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold"></div>

            <button type="button" id="btnCheckout" onclick="submitTransaction()"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#15803D] hover:bg-[#064E3B] disabled:opacity-50 text-white font-bold text-sm shadow-lg shadow-emerald-700/20 flex items-center justify-center gap-2 transition">
                <i class="fa-solid fa-check-circle"></i>
                <span>Simpan Transaksi</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $allProductsJs = $barangList->map(fn ($b) => [
        'id' => $b->id,
        'nama' => $b->nama_barang,
        'harga' => $b->harga,
        'stok' => $b->stok,
    ])->values();
@endphp
<script>
    const activeDiscounts = @json($diskonAktif);
    const allProducts = @json($allProductsJs);

    let cart = [];
    let selectedCategory = 'all';
    let statusBayar = 'lunas';

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    function getBestDiscountPerUnit(barangId, harga, qty) {
        let best = 0;
        activeDiscounts.forEach(d => {
            if (d.status !== 'aktif' || qty < d.minimal_qty) return;
            if (d.barang_id === null || Number(d.barang_id) === Number(barangId)) {
                const pot = d.tipe === 'persen'
                    ? Math.round(harga * (d.nilai_diskon / 100))
                    : Math.min(harga, Number(d.nilai_diskon));
                if (pot > best) best = pot;
            }
        });
        return best;
    }

    function setStatusBayar(status) {
        statusBayar = status;
        const btnLunas = document.getElementById('btnLunas');
        const btnKasbon = document.getElementById('btnKasbon');
        const pelangganWrap = document.getElementById('pelangganWrap');
        const tunaiWrap = document.getElementById('tunaiWrap');

        if (status === 'lunas') {
            btnLunas.className = 'py-2 rounded-xl text-xs font-bold bg-[#15803D] text-white transition';
            btnKasbon.className = 'py-2 rounded-xl text-xs font-bold bg-slate-200 text-slate-700 hover:bg-amber-100 transition';
            pelangganWrap.classList.add('hidden');
            tunaiWrap.classList.remove('hidden');
        } else {
            btnKasbon.className = 'py-2 rounded-xl text-xs font-bold bg-amber-500 text-white transition';
            btnLunas.className = 'py-2 rounded-xl text-xs font-bold bg-slate-200 text-slate-700 hover:bg-emerald-100 transition';
            pelangganWrap.classList.remove('hidden');
            tunaiWrap.classList.add('hidden');
        }
        hideError();
    }

    function selectCategory(catId, btn) {
        selectedCategory = catId;
        document.querySelectorAll('.cat-pill').forEach(el => {
            el.className = 'cat-pill px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition';
        });
        btn.className = 'cat-pill px-4 py-2 rounded-xl text-xs font-bold bg-[#15803D] text-white shadow-sm transition';
        filterProducts();
    }

    function filterProducts() {
        const keyword = document.getElementById('posSearch').value.toLowerCase().trim();
        document.querySelectorAll('.product-card').forEach(card => {
            const matchName = card.dataset.name.includes(keyword);
            const matchCat = selectedCategory === 'all' || card.dataset.kategori === selectedCategory;
            card.classList.toggle('hidden', !(matchName && matchCat));
        });
    }

    function addToCart(id, nama, harga, stok) {
        hideError();
        const existing = cart.find(item => item.barang_id === id);
        if (existing) {
            if (existing.jumlah + 1 > stok) {
                showError(`Stok ${nama} tidak mencukupi (maksimal ${stok}).`);
                return;
            }
            existing.jumlah += 1;
        } else {
            if (stok < 1) {
                showError(`Stok ${nama} habis.`);
                return;
            }
            cart.push({ barang_id: id, nama, harga, stok, jumlah: 1 });
        }
        renderCart();
    }

    function updateQty(index, delta) {
        hideError();
        const item = cart[index];
        const nextQty = item.jumlah + delta;
        if (nextQty <= 0) {
            cart.splice(index, 1);
        } else if (nextQty > item.stok) {
            showError(`Stok ${item.nama} tidak mencukupi (maksimal ${item.stok}).`);
            return;
        } else {
            item.jumlah = nextQty;
        }
        renderCart();
    }

    function clearCart() {
        cart = [];
        document.getElementById('uangBayar').value = '';
        document.getElementById('namaPelanggan').value = '';
        hideError();
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cartItems');
        if (cart.length === 0) {
            container.innerHTML = `
                <div class="text-center py-8 text-slate-400 text-sm">
                    <i class="fa-solid fa-basket-shopping text-3xl mb-2 opacity-40"></i>
                    <p>Belum ada barang dipilih.<br>Klik produk di sebelah kiri.</p>
                </div>`;
            updateTotals();
            return;
        }

        container.innerHTML = cart.map((item, idx) => {
            const discPerUnit = getBestDiscountPerUnit(item.barang_id, item.harga, item.jumlah);
            const finalUnit = Math.max(0, item.harga - discPerUnit);
            return `
            <div class="flex items-center justify-between gap-2 p-3 rounded-xl bg-slate-50 border border-slate-100">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-slate-800 truncate">${item.nama}</p>
                    <p class="text-xs text-slate-500">
                        ${formatRupiah(finalUnit)} &times; ${item.jumlah}
                        ${discPerUnit > 0 ? `<span class="text-amber-600 font-bold ml-1">(-${formatRupiah(discPerUnit * item.jumlah)})</span>` : ''}
                    </p>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" onclick="updateQty(${idx}, -1)" class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-red-50 hover:text-red-600 font-bold text-xs">-</button>
                    <span class="w-6 text-center text-xs font-extrabold text-slate-800">${item.jumlah}</span>
                    <button type="button" onclick="updateQty(${idx}, 1)" class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-[#15803D] font-bold text-xs">+</button>
                </div>
                <div class="text-right min-w-[74px]">
                    <p class="text-xs font-extrabold text-slate-800">${formatRupiah(finalUnit * item.jumlah)}</p>
                </div>
            </div>`;
        }).join('');

        updateTotals();
    }

    function updateTotals() {
        let totalBayar = 0;
        let totalDiskon = 0;
        cart.forEach(item => {
            const discPerUnit = getBestDiscountPerUnit(item.barang_id, item.harga, item.jumlah);
            totalDiskon += discPerUnit * item.jumlah;
            totalBayar += Math.max(0, item.harga - discPerUnit) * item.jumlah;
        });

        const bayar = parseInt(document.getElementById('uangBayar').value || '0', 10);
        const kembalian = Math.max(0, bayar - totalBayar);

        document.getElementById('diskonDisplay').textContent = '- ' + formatRupiah(totalDiskon);
        document.getElementById('subtotalDisplay').textContent = formatRupiah(totalBayar);
        document.getElementById('kembalianDisplay').textContent = formatRupiah(kembalian);
    }

    function showError(msg) {
        const el = document.getElementById('posError');
        el.textContent = msg;
        el.classList.remove('hidden');
    }

    function hideError() {
        document.getElementById('posError').classList.add('hidden');
    }

    async function submitTransaction() {
        hideError();
        if (cart.length === 0) {
            showError('Keranjang belanja masih kosong.');
            return;
        }

        const namaPelanggan = document.getElementById('namaPelanggan').value.trim();
        if (statusBayar === 'kasbon' && !namaPelanggan) {
            showError('Nama pelanggan wajib diisi untuk transaksi Kasbon.');
            return;
        }

        let totalBayar = 0;
        cart.forEach(item => {
            const discPerUnit = getBestDiscountPerUnit(item.barang_id, item.harga, item.jumlah);
            totalBayar += Math.max(0, item.harga - discPerUnit) * item.jumlah;
        });

        const bayar = parseInt(document.getElementById('uangBayar').value || '0', 10);
        if (statusBayar === 'lunas' && (isNaN(bayar) || bayar < totalBayar)) {
            showError('Uang bayar kurang dari total belanja.');
            return;
        }

        const btn = document.getElementById('btnCheckout');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Memproses...</span>';

        try {
            const response = await fetch("{{ route('kasir.pos.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    items: cart.map(i => ({ barang_id: i.barang_id, jumlah: i.jumlah })),
                    status_bayar: statusBayar,
                    nama_pelanggan: namaPelanggan,
                    bayar: statusBayar === 'kasbon' ? 0 : bayar,
                }),
            });

            const data = await response.json();
            if (!response.ok) {
                const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal memproses transaksi.');
                showError(firstErr);
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-check-circle"></i><span>Simpan Transaksi</span>';
                return;
            }

            alert(data.message || 'Transaksi berhasil disimpan!');
            window.location.href = data.redirect_url;
        } catch (err) {
            showError('Terjadi kesalahan jaringan. Silakan coba lagi.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check-circle"></i><span>Simpan Transaksi</span>';
        }
    }

    // Auto-add barang jika datang dari Katalog Barang (?add=ID)
    const params = new URLSearchParams(window.location.search);
    const addId = params.get('add');
    if (addId) {
        const found = allProducts.find(p => String(p.id) === String(addId));
        if (found) addToCart(found.id, found.nama, found.harga, found.stok);
    }
</script>
@endpush
