<x-guest-layout>
    <div class="grid grid-cols-1 lg:grid-cols-12 rounded-3xl bg-white border border-gray-100 shadow-2xl shadow-indigo-500/10 overflow-hidden">

        <!-- Left Showcase Side (5 Cols on LG) - Rich Vibrant Gradient -->
        <div class="lg:col-span-5 p-8 sm:p-12 bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 text-white border-b lg:border-b-0 lg:border-r border-indigo-500/30 flex flex-col justify-between relative overflow-hidden">
            <!-- Decorative Light Particles -->
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-violet-400/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-md border border-white/25 mb-6 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    Akun Pembeli Resmi
                </span>

                <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight leading-tight">
                    Masuk ke Velora & Lanjutkan Belanjamu
                </h2>
                <p class="text-sm text-indigo-100 mt-3 leading-relaxed">
                    Nikmati penawaran eksklusif, lacak status pengiriman pesanan secara langsung, dan kelola keranjang belanja Anda dengan aman.
                </p>

                <!-- Value Props List -->
                <div class="mt-8 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0 shadow-xs backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-white">Bebas Ongkir Seluruh Indonesia</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0 shadow-xs backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-white">100% Produk Original & Bergaransi</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0 shadow-xs backdrop-blur-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-white">Pelacakan Pesanan Live Real-Time</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Note -->
            <div class="relative z-10 pt-8 mt-8 border-t border-white/20 text-xs text-indigo-100">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-extrabold text-white underline hover:text-amber-200 ml-1 transition">
                    Daftar Akun Baru Sekarang &rarr;
                </a>
            </div>
        </div>

        <!-- Right Form Side (7 Cols on LG) - Clean Bright White -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center bg-white">
            <div class="max-w-md w-full mx-auto">
                <div class="mb-8">
                    <h3 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Selamat Datang Kembali!</h3>
                    <p class="text-sm text-gray-500 mt-1">Silakan masukkan email dan kata sandi akun Anda.</p>
                </div>

                <!-- Session Status Message -->
                @if (session('status'))
                    <div class="mb-6 p-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-900 text-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-800 mb-2">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@email.com"
                                class="w-full px-4 py-3.5 bg-gray-50 hover:bg-white focus:bg-white border border-gray-300 rounded-2xl text-gray-950 placeholder-gray-400 text-base focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all shadow-xs"
                            >
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-sm font-bold text-gray-800">
                                Kata Sandi
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                                    Lupa Kata Sandi?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full px-4 py-3.5 bg-gray-50 hover:bg-white focus:bg-white border border-gray-300 rounded-2xl text-gray-950 placeholder-gray-400 text-base focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all shadow-xs"
                            >
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded bg-gray-50 border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            >
                            <span class="ms-2.5 text-xs sm:text-sm font-bold text-gray-700">Ingat Saya di Perangkat Ini</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full py-4 px-6 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 active:scale-98 text-white font-black text-base rounded-2xl shadow-lg shadow-indigo-600/25 transition-all duration-200 flex items-center justify-center gap-2 group"
                    >
                        <span>Masuk ke Akun</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </button>
                </form>

                <div class="mt-8 text-center sm:hidden text-xs text-gray-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:underline ml-1">
                        Daftar Akun Baru
                    </a>
                </div>
            </div>
        </div>

    </div>
</x-guest-layout>
