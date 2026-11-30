<x-storefront-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <!-- Tracking Form Card -->
        <div class="bg-white rounded-3xl border border-gray-200 p-8 sm:p-12 shadow-sm">
            <div class="text-center mb-10">
                <div class="w-16 h-16 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center mx-auto mb-4 shadow-xs">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.948c0-.621-.504-1.125-1.125-1.125H5.25A1.125 1.125 0 004.125 6.625v1.375"/>
                    </svg>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Lacak Status Pesanan</h1>
                <p class="text-sm sm:text-base text-gray-500 mt-2 max-w-md mx-auto">
                    Masukkan nomor pesanan dan alamat email yang Anda gunakan saat checkout untuk melihat status pengiriman terkini.
                </p>
            </div>

            @if (session('error'))
                <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('info'))
                <div class="mb-6 p-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-900 text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-indigo-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <form action="{{ route('orders.track') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="order_number" class="block text-sm font-bold text-gray-800 mb-2">
                        Nomor Pesanan Velora <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="order_number"
                        name="order_number"
                        value="{{ old('order_number', session('order_number')) }}"
                        required
                        placeholder="Contoh: VEL-20261118-XXXXX"
                        class="w-full px-5 py-3.5 bg-gray-50 border border-gray-300 rounded-2xl text-base uppercase font-bold focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition"
                    >
                    <span class="text-xs text-gray-400 mt-1.5 block">Nomor pesanan dapat dilihat pada invoice atau email konfirmasi checkout.</span>
                </div>

                <div>
                    <label for="customer_email" class="block text-sm font-bold text-gray-800 mb-2">
                        Alamat Email Pemesan <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="email"
                        id="customer_email"
                        name="customer_email"
                        value="{{ old('customer_email') }}"
                        required
                        placeholder="Contoh: nama@gmail.com"
                        class="w-full px-5 py-3.5 bg-gray-50 border border-gray-300 rounded-2xl text-base focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-4 px-6 bg-indigo-600 hover:bg-indigo-700 active:scale-98 text-white font-black text-base rounded-2xl shadow-md transition-all flex items-center justify-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Lacak Pesanan Sekarang</span>
                </button>
            </form>

            <div class="mt-10 pt-8 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center text-xs text-gray-500">
                <div>
                    <strong class="font-bold text-gray-900 block text-sm mb-1">Nomor Resi Otomatis</strong>
                    <span>Resi pengiriman diterbitkan begitu barang dikirim kurir.</span>
                </div>
                <div>
                    <strong class="font-bold text-gray-900 block text-sm mb-1">Live Status Update</strong>
                    <span>Pantau perjalanan pesanan langsung dari gadget Anda.</span>
                </div>
                <div>
                    <strong class="font-bold text-gray-900 block text-sm mb-1">Bantuan CS Velora</strong>
                    <span>Butuh bantuan? Tim customer care siap melayani Anda.</span>
                </div>
            </div>
        </div>

    </div>
</x-storefront-layout>
