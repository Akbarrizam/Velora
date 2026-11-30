<x-guest-layout>
    <div class="max-w-md mx-auto p-8 sm:p-10 rounded-3xl bg-white border border-gray-100 shadow-2xl shadow-indigo-500/10">
        <div class="mb-6">
            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200 mb-3">
                Pemulihan Akun
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Lupa Kata Sandi?</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-2 leading-relaxed">
                Tidak masalah. Masukkan email akun Anda dan kami akan mengirimkan tautan untuk membuat kata sandi baru.
            </p>
        </div>

        <!-- Session Status -->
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

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-bold text-gray-800 mb-2">
                    Alamat Email Terdaftar
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@email.com"
                    class="w-full px-4 py-3.5 bg-gray-50 hover:bg-white focus:bg-white border border-gray-300 rounded-2xl text-gray-950 placeholder-gray-400 text-base focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all shadow-xs"
                >
            </div>

            <button
                type="submit"
                class="w-full py-4 px-6 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 active:scale-98 text-white font-black text-base rounded-2xl shadow-lg shadow-indigo-600/25 transition-all duration-200 text-center block"
            >
                Kirim Tautan Reset Sandi &rarr;
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-gray-500">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:underline ml-1">
                Kembali ke Halaman Masuk
            </a>
        </div>
    </div>
</x-guest-layout>
