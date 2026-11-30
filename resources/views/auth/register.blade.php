<x-guest-layout>
    <div class="grid grid-cols-1 lg:grid-cols-12 rounded-3xl bg-white border border-gray-100 shadow-2xl shadow-indigo-500/10 overflow-hidden">

        <!-- Left Showcase Side (5 Cols on LG) - Rich Vibrant Violet Gradient -->
        <div class="lg:col-span-5 p-8 sm:p-12 bg-gradient-to-br from-violet-600 via-purple-700 to-indigo-800 text-white border-b lg:border-b-0 lg:border-r border-violet-500/30 flex flex-col justify-between relative overflow-hidden">
            <!-- Decorative Light Particles -->
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-indigo-400/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-md border border-white/25 mb-6 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                    Gabung Komunitas Velora
                </span>

                <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight leading-tight">
                    Daftar Akun & Nikmati Akses Belanja Eksklusif
                </h2>
                <p class="text-sm text-purple-100 mt-3 leading-relaxed">
                    Satu akun untuk kemudahan belanja ribuan produk lifestyle, elektronik, dan fashion terkurasi dengan jaminan keaslian.
                </p>

                <!-- Value Props List -->
                <div class="mt-8 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0 shadow-xs backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-white">Voucher & Promo Pengguna Baru</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0 shadow-xs backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-white">Simpan Alamat untuk Checkout Cepat</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0 shadow-xs backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-white">Riwayat Transaksi & Resi Live</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Note -->
            <div class="relative z-10 pt-8 mt-8 border-t border-white/20 text-xs text-purple-100">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-extrabold text-white underline hover:text-amber-200 ml-1 transition">
                    Masuk ke Akun Anda &rarr;
                </a>
            </div>
        </div>

        <!-- Right Form Side (7 Cols on LG) - Clean Bright White -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center bg-white">
            <div class="max-w-md w-full mx-auto">
                <div class="mb-8">
                    <h3 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Buat Akun Baru</h3>
                    <p class="text-sm text-gray-500 mt-1">Lengkapi data berikut untuk bergabung bersama Velora.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-800 mb-2">
                            Nama Lengkap
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Contoh: Budi Santoso"
                            class="w-full px-4 py-3 bg-gray-50 hover:bg-white focus:bg-white border border-gray-300 rounded-2xl text-gray-950 placeholder-gray-400 text-base focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all shadow-xs"
                        >
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-800 mb-2">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="username"
                            placeholder="nama@email.com"
                            class="w-full px-4 py-3 bg-gray-50 hover:bg-white focus:bg-white border border-gray-300 rounded-2xl text-gray-950 placeholder-gray-400 text-base focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all shadow-xs"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-800 mb-2">
                            Kata Sandi (Minimal 8 Karakter)
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="w-full px-4 py-3 bg-gray-50 hover:bg-white focus:bg-white border border-gray-300 rounded-2xl text-gray-950 placeholder-gray-400 text-base focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all shadow-xs"
                        >
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-gray-800 mb-2">
                            Ulangi Kata Sandi
                        </label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="w-full px-4 py-3 bg-gray-50 hover:bg-white focus:bg-white border border-gray-300 rounded-2xl text-gray-950 placeholder-gray-400 text-base focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all shadow-xs"
                        >
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full py-4 px-6 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 active:scale-98 text-white font-black text-base rounded-2xl shadow-lg shadow-indigo-600/25 transition-all duration-200 flex items-center justify-center gap-2 group"
                        >
                            <span>Daftar Akun Sekarang</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center sm:hidden text-xs text-gray-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:underline ml-1">
                        Masuk
                    </a>
                </div>
            </div>
        </div>

    </div>
</x-guest-layout>
