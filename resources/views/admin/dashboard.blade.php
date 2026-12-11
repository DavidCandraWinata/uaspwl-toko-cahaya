@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">Dashboard Admin</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ringkasan penjualan, laba bersih, piutang kasbon, dan stok Toko Cahaya</p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-xl border border-slate-200 text-sm font-medium text-slate-600 shadow-sm">
            <i class="fa-regular fa-calendar text-[#15803D]"></i>
            <span>{{ now()->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    <!-- Baris Atas: 4 Kartu KPI -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <!-- Total Penjualan Bulan Ini -->
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full">Bulan Ini</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Total Penjualan Bulan Ini</p>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-1">Rp {{ number_format($penjualanBulanIni, 0, ',', '.') }}</h3>
        </div>

        <!-- Total Laba Bersih Bulan Ini -->
        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-emerald-100 text-[#15803D] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
                <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">Laba Bersih</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Total Laba Bersih Bulan Ini</p>
            <h3 class="text-2xl font-extrabold text-[#15803D] mt-1">Rp {{ number_format($labaBulanIni, 0, ',', '.') }}</h3>
        </div>

        <!-- Total Kasbon Belum Lunas -->
        <a href="{{ route('kasbon.index') }}" class="block bg-white rounded-2xl p-5 border border-amber-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-book-bookmark"></i>
                </div>
                <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full">{{ $jumlahKasbonBelumLunas }} Nota</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Total Kasbon Belum Lunas</p>
            <h3 class="text-2xl font-extrabold text-amber-600 mt-1">Rp {{ number_format($totalKasbonBelumLunas, 0, ',', '.') }}</h3>
        </a>

        <!-- Jumlah Barang Stok Menipis -->
        <div class="bg-white rounded-2xl p-5 border border-red-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-xl bg-red-100 text-red-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <span class="text-xs font-semibold text-red-700 bg-red-50 px-2.5 py-1 rounded-full">Perlu Restock</span>
            </div>
            <p class="text-xs font-medium text-slate-500">Barang Stok Menipis</p>
            <h3 class="text-2xl font-extrabold text-red-600 mt-1">{{ $jumlahStokMenipis }} Item</h3>
        </div>
    </div>

    <!-- Baris Tengah: Grafik Penjualan vs Laba (Kiri) + Top 5 Best Seller (Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Grafik Penjualan vs Laba -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-base font-bold text-slate-800">Perbandingan Penjualan vs Laba</h2>
                    <p class="text-xs text-slate-400">Tren omzet kotor dibandingkan laba bersih toko</p>
                </div>
                <div class="inline-flex rounded-xl bg-slate-100 p-1">
                    <button type="button" id="btnHarian" onclick="switchChart('harian')"
                            class="px-3.5 py-1.5 text-xs font-bold rounded-lg bg-[#15803D] text-white transition">
                        7 Hari
                    </button>
                    <button type="button" id="btnBulanan" onclick="switchChart('bulanan')"
                            class="px-3.5 py-1.5 text-xs font-bold rounded-lg text-slate-600 hover:text-slate-800 transition">
                        6 Bulan
                    </button>
                </div>
            </div>
            <div class="h-72">
                <canvas id="salesProfitChart"></canvas>
            </div>
        </div>

        <!-- Widget Top 5 Best Seller -->
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800">Top 5 Best Seller</h2>
                    <p class="text-xs text-slate-400">Produk paling laris terjual</p>
                </div>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center">
                    <i class="fa-solid fa-trophy"></i>
                </span>
            </div>

            <div class="space-y-3 flex-1">
                @forelse ($topBestSellers as $idx => $prod)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50/80 hover:bg-emerald-50/50 transition">
                        <div class="relative shrink-0">
                            @if ($prod->gambar)
                                <img src="{{ asset('storage/' . $prod->gambar) }}" alt="{{ $prod->nama_barang }}"
                                     class="w-11 h-11 rounded-xl object-cover border border-slate-200">
                            @else
                                <div class="w-11 h-11 rounded-xl bg-emerald-100/70 text-[#15803D] flex items-center justify-center text-base">
                                    <i class="{{ $prod->ikon ?: 'fa-solid fa-box' }}"></i>
                                </div>
                            @endif
                            <span class="absolute -top-1.5 -left-1.5 w-5 h-5 rounded-full bg-[#064E3B] text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $idx + 1 }}
                            </span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-slate-800 truncate">{{ $prod->nama_barang }}</p>
                            <p class="text-xs text-slate-500">{{ $prod->nama_kategori ?? '-' }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-xs font-extrabold text-[#15803D]">{{ $prod->total_terjual }} pcs</p>
                            <p class="text-[11px] text-slate-400">Rp {{ number_format($prod->total_omzet, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-slate-400 text-sm">Belum ada data penjualan.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Baris Bawah: Tabel Peringatan Stok Menipis -->
    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-red-100 text-red-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-bell"></i>
                </span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Peringatan Stok Menipis (Stok &le; Stok Minimal)</h2>
                    <p class="text-xs text-slate-400">Klik tombol Restock Sekarang untuk mencatat barang masuk dari supplier</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 rounded-l-xl">Nama Barang</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-center">Stok Saat Ini</th>
                        <th class="px-4 py-3 text-center">Stok Minimal</th>
                        <th class="px-4 py-3 rounded-r-xl text-center">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($stokMenipis as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3.5 font-bold text-slate-800">{{ $item->nama_barang }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">{{ $item->stok }} pcs</span>
                            </td>
                            <td class="px-4 py-3.5 text-center text-slate-600 font-semibold">{{ $item->stok_minimal }} pcs</td>
                            <td class="px-4 py-3.5 text-center">
                                <a href="{{ route('admin.barang_masuk.index', ['barang_id' => $item->id]) }}"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#15803D] hover:bg-[#064E3B] text-white text-xs font-bold transition">
                                    <i class="fa-solid fa-truck-ramp-box"></i>
                                    <span>Restock Sekarang</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-emerald-600 font-semibold">
                                <i class="fa-solid fa-circle-check mr-1"></i> Semua stok barang dalam kondisi aman!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Peringatan Barang Expired / Hampir Expired -->
    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-calendar-xmark"></i>
                </span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Peringatan Barang Expired &amp; Hampir Expired (&le; 30 Hari)</h2>
                    <p class="text-xs text-slate-400">Pantau tanggal kedaluwarsa barang agar produk tetap layak jual</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 rounded-l-xl">Nama Barang</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-center">Tanggal Expired</th>
                        <th class="px-4 py-3 text-center">Stok</th>
                        <th class="px-4 py-3 rounded-r-xl text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($barangExpired as $expItem)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3.5 font-bold text-slate-800">{{ $expItem->nama_barang }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $expItem->kategori->nama_kategori ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-center font-semibold text-slate-700">{{ $expItem->tanggal_expired->format('d/m/Y') }}</td>
                            <td class="px-4 py-3.5 text-center text-slate-700">{{ $expItem->stok }} pcs</td>
                            <td class="px-4 py-3.5 text-center">
                                @if ($expItem->statusExpired() === 'expired')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">Sudah Expired</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700">Hampir Expired</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-emerald-600 font-semibold">
                                <i class="fa-solid fa-circle-check mr-1"></i> Tidak ada barang yang mendekati tanggal expired.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const harianLabels = @json($harianLabels);
    const harianPenjualan = @json($harianPenjualan);
    const harianLaba = @json($harianLaba);

    const bulananLabels = @json($bulananLabels);
    const bulananPenjualan = @json($bulananPenjualan);
    const bulananLaba = @json($bulananLaba);

    const ctx = document.getElementById('salesProfitChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: harianLabels,
            datasets: [
                {
                    label: 'Penjualan (Rp)',
                    data: harianPenjualan,
                    backgroundColor: 'rgba(59, 130, 246, 0.85)',
                    borderRadius: 6,
                },
                {
                    label: 'Laba Bersih (Rp)',
                    data: harianLaba,
                    backgroundColor: 'rgba(21, 128, 61, 0.9)',
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, font: { size: 12, weight: '600' } } },
                tooltip: {
                    callbacks: {
                        label: (c) => c.dataset.label + ': Rp ' + Number(c.raw).toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#F1F5F9' },
                    ticks: { callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID') }
                },
                x: { grid: { display: false } }
            }
        }
    });

    function switchChart(mode) {
        const btnH = document.getElementById('btnHarian');
        const btnB = document.getElementById('btnBulanan');
        if (mode === 'harian') {
            chart.data.labels = harianLabels;
            chart.data.datasets[0].data = harianPenjualan;
            chart.data.datasets[1].data = harianLaba;
            btnH.className = 'px-3.5 py-1.5 text-xs font-bold rounded-lg bg-[#15803D] text-white transition';
            btnB.className = 'px-3.5 py-1.5 text-xs font-bold rounded-lg text-slate-600 hover:text-slate-800 transition';
        } else {
            chart.data.labels = bulananLabels;
            chart.data.datasets[0].data = bulananPenjualan;
            chart.data.datasets[1].data = bulananLaba;
            btnB.className = 'px-3.5 py-1.5 text-xs font-bold rounded-lg bg-[#15803D] text-white transition';
            btnH.className = 'px-3.5 py-1.5 text-xs font-bold rounded-lg text-slate-600 hover:text-slate-800 transition';
        }
        chart.update();
    }
</script>
@endpush
