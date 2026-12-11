<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Cahaya') — Sistem Informasi POS & Inventaris</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        emeraldDeep: '#064E3B',
                        emeraldPrimary: '#15803D',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: #fff !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="no-print w-64 bg-[#064E3B] text-white flex flex-col shrink-0 shadow-xl fixed inset-y-0 left-0 z-30">
            <!-- Brand -->
            <div class="px-6 py-6 flex flex-col items-center border-b border-white/10">
                <div class="w-16 h-16 rounded-2xl bg-white p-1.5 flex items-center justify-center shadow-lg border-2 border-white/30 mb-2.5 overflow-hidden">
                    <img src="{{ asset('images/logo-toko-cahaya.jpg') }}" alt="Logo Toko Cahaya" class="w-full h-full object-contain">
                </div>
                <span class="text-lg font-extrabold tracking-tight">
                    Toko <span class="text-amber-300">Cahaya</span>
                </span>
            </div>

            <!-- User Profile (Nama & Role saja, tanpa email) -->
            <div class="px-5 py-4 border-b border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-600/60 border border-emerald-400/40 flex items-center justify-center font-bold text-sm uppercase shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-md bg-white/15 text-emerald-200 mt-0.5">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-house w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.kasir.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.kasir.*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-users w-5 text-center"></i>
                        <span>Kelola Kasir</span>
                    </a>
                    <a href="{{ route('admin.kategori.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.kategori.*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-tags w-5 text-center"></i>
                        <span>Kategori Barang</span>
                    </a>
                    <a href="{{ route('admin.barang.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.barang.*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-boxes-stacked w-5 text-center"></i>
                        <span>Etalase Barang</span>
                    </a>
                    <a href="{{ route('admin.diskon.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.diskon.*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-percent w-5 text-center"></i>
                        <span>Promo &amp; Diskon</span>
                    </a>
                    <a href="{{ route('admin.barang_masuk.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.barang_masuk.*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-truck-ramp-box w-5 text-center"></i>
                        <span>Barang Masuk</span>
                    </a>
                    <a href="{{ route('kasbon.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('kasbon.*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-book-bookmark w-5 text-center"></i>
                        <span>Daftar Kasbon</span>
                    </a>
                    <a href="{{ route('admin.laporan.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-file-invoice-dollar w-5 text-center"></i>
                        <span>Laporan &amp; Laba</span>
                    </a>
                @else
                    <a href="{{ route('kasir.pos') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('kasir.pos*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-cash-register w-5 text-center"></i>
                        <span>POS</span>
                    </a>
                    <a href="{{ route('kasir.barang') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('kasir.barang*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-store w-5 text-center"></i>
                        <span>Katalog Barang</span>
                    </a>
                    <a href="{{ route('kasbon.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('kasbon.*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-book-bookmark w-5 text-center"></i>
                        <span>Daftar Kasbon</span>
                    </a>
                    <a href="{{ route('kasir.riwayat') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('kasir.riwayat*') ? 'bg-[#15803D] text-white shadow-md' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>
                        <span>Riwayat Transaksi</span>
                    </a>
                @endif
            </nav>

            <!-- Logout -->
            <div class="p-3 border-t border-white/10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-emerald-100/80 hover:bg-red-500/20 hover:text-red-200 transition">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-64 flex flex-col min-h-screen">
            <main class="flex-1 p-6 lg:p-8">
                @if (session('success'))
                    <div class="no-print mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="no-print mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-exclamation text-red-600 text-base"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="no-print mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm shadow-sm">
                        <div class="flex items-center gap-2 font-semibold mb-1">
                            <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
                            <span>Terjadi kesalahan input:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
