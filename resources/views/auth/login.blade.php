<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Toko Cahaya POS & Inventaris</title>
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
                        emeraldLight: '#DCFCE7',
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans bg-[#F8FAFC] min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 min-h-[600px] border border-slate-100">
        <!-- Left Panel (Branding) -->
        <div class="relative bg-[#064E3B] p-10 flex flex-col justify-between text-white overflow-hidden">
            <!-- Background Logo (Jelas namun teks tetap terbaca) -->
            <div class="absolute inset-0 bg-center bg-cover opacity-40 pointer-events-none"
                 style="background-image: url('{{ asset('images/logo-toko-cahaya.jpg') }}');"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-[#064E3B]/65 via-[#065F46]/40 to-[#064E3B]/75 pointer-events-none"></div>
            <div class="absolute -top-20 -right-20 w-72 h-72 bg-emerald-400/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-yellow-300/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col items-center text-center mt-4">
                <div class="w-24 h-24 rounded-2xl bg-white p-2 flex items-center justify-center shadow-xl border-2 border-white/40 mb-4 overflow-hidden">
                    <img src="{{ asset('images/logo-toko-cahaya.jpg') }}" alt="Logo Toko Cahaya" class="w-full h-full object-contain">
                </div>
                <h1 class="text-3xl font-extrabold tracking-tight">
                    Toko <span class="text-amber-300">Cahaya</span>
                </h1>
                <p class="text-emerald-100/90 text-sm mt-1 font-medium">Belanja Mudah, Usaha Maju</p>
            </div>

            <div class="relative z-10 space-y-4 my-8">
                <div class="flex items-center gap-4 bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/30 flex items-center justify-center text-amber-300 shrink-0">
                        <i class="fa-solid fa-cash-register text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm">Kasir Modern (POS)</p>
                        <p class="text-xs text-emerald-100/80">Transaksi cepat, kembalian otomatis & cetak struk</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/30 flex items-center justify-center text-amber-300 shrink-0">
                        <i class="fa-solid fa-boxes-stacked text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm">Manajemen Stok</p>
                        <p class="text-xs text-emerald-100/80">Pantau stok sembako, ATK, galon & peralatan masak</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/30 flex items-center justify-center text-amber-300 shrink-0">
                        <i class="fa-solid fa-chart-line text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm">Laporan Lengkap</p>
                        <p class="text-xs text-emerald-100/80">Rekap penjualan harian, bulanan & ekspor PDF</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-center text-xs text-emerald-200/70">
                UMKM Sembako • ATK • Galon • Peralatan Masak
            </div>
        </div>

        <!-- Right Panel (Login Form) -->
        <div class="p-10 md:p-14 flex flex-col justify-center bg-white relative">
            <div class="max-w-sm w-full mx-auto">
                <div class="text-center mb-8">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-800 leading-tight">
                        Selamat Datang<br>di <span class="text-[#15803D]">Toko Cahaya</span>
                    </h2>
                    <p class="text-slate-500 text-sm mt-2">Masuk dengan akun Anda untuk melanjutkan</p>
                </div>

                @if (session('success'))
                    <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <i class="fa-regular fa-user"></i>
                            </span>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan username"
                                required
                                autofocus
                                class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D] focus:bg-white transition"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                required
                                class="w-full pl-11 pr-11 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:border-[#15803D] focus:bg-white transition"
                            >
                            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600">
                                <i id="eyeIcon" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3.5 px-6 rounded-xl bg-[#15803D] hover:bg-[#064E3B] text-white font-bold text-sm shadow-lg shadow-emerald-700/20 flex items-center justify-center gap-2 transition duration-200"
                    >
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        <span>Login</span>
                    </button>
                </form>

                <p class="text-center text-xs text-slate-400 mt-10">
                    &copy; {{ date('Y') }} Toko Cahaya. Semua hak dilindungi.
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
