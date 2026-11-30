<x-storefront-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8 font-medium">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
            <span>/</span>
            <span class="text-gray-950 font-bold">Keranjang Belanja</span>
        </nav>

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl sm:text-3xl font-black text-gray-950 flex items-center gap-3">
                <span>Keranjang Belanja</span>
                @if ($itemCount > 0)
                    <span class="text-sm font-extrabold px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 border border-indigo-300">
                        {{ $itemCount }} Barang
                    </span>
                @endif
            </h1>
            @if ($cartItems->count() > 0)
                <a href="{{ route('home') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1.5 transition">
                    <span>&larr; Lanjut Belanja</span>
                </a>
            @endif
        </div>

        @if ($cartItems->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                <!-- Left Column: Cart Items List -->
                <div class="lg:col-span-2 space-y-4">
                    @foreach ($cartItems as $item)
                        <div class="bg-white rounded-2xl border border-gray-200 p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 shadow-xs hover:border-gray-300 transition-all">
                            <!-- Product Image & Details -->
                            <div class="flex items-center gap-4 flex-1">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-50 rounded-xl overflow-hidden shrink-0 border border-gray-200 flex items-center justify-center p-1.5">
                                    @if ($item->product->image)
                                        <img
                                            src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->name }}"
                                            class="w-full h-full object-cover rounded-lg"
                                        >
                                    @else
                                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <span class="text-xs font-black text-indigo-700 uppercase tracking-wider block mb-1">
                                        {{ $item->product->category->name ?? 'Produk' }}
                                    </span>
                                    <h3 class="font-bold text-gray-900 text-base sm:text-lg hover:text-indigo-600 transition leading-snug">
                                        <a href="{{ route('products.show', $item->product->slug) }}">
                                            {{ $item->product->name }}
                                        </a>
                                    </h3>
                                    <span class="text-sm font-semibold text-gray-500 block mt-1.5">
                                        Rp {{ number_format($item->product->price, 0, ',', '.') }} <span class="text-xs text-gray-400">/ barang</span>
                                    </span>

                                    @if ($item->product->stock < $item->quantity)
                                        <span class="text-xs font-bold text-red-600 bg-red-50 px-2.5 py-0.5 rounded-md inline-block mt-2">
                                            Stok sisa {{ $item->product->stock }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Quantity Controls & Subtotal -->
                            <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto pt-4 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                                <!-- Update Quantity Form -->
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center border border-gray-300 rounded-xl overflow-hidden bg-white shadow-xs">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        name="quantity"
                                        value="{{ $item->quantity - 1 }}"
                                        class="w-10 h-10 flex items-center justify-center text-gray-700 hover:bg-gray-100 active:scale-95 transition font-black text-base"
                                        title="Kurang"
                                    >&minus;</button>
                                    <span class="w-12 text-center text-sm font-black text-gray-900">
                                        {{ $item->quantity }}
                                    </span>
                                    <button
                                        type="submit"
                                        name="quantity"
                                        value="{{ $item->quantity + 1 }}"
                                        @disabled($item->quantity >= $item->product->stock)
                                        class="w-10 h-10 flex items-center justify-center text-gray-700 hover:bg-gray-100 disabled:opacity-30 disabled:hover:bg-transparent active:scale-95 transition font-black text-base"
                                        title="Tambah"
                                    >&plus;</button>
                                </form>

                                <!-- Subtotal -->
                                <div class="text-right min-w-[7.5rem]">
                                    <span class="text-xs text-gray-400 block sm:hidden">Total:</span>
                                    <span class="text-base sm:text-lg font-black text-gray-950 block">
                                        Rp {{ number_format($item->getSubtotal(), 0, ',', '.') }}
                                    </span>
                                </div>

                                <!-- Delete Action -->
                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $item->product->name }} dari keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="p-2.5 text-gray-400 hover:text-red-600 transition rounded-xl hover:bg-red-50"
                                        title="Hapus barang"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Right Column: Order Summary -->
                <div class="bg-white rounded-3xl border border-gray-200 p-7 shadow-sm sticky top-28 space-y-5">
                    <h2 class="text-lg font-black text-gray-950 pb-4 border-b border-gray-200">
                        Ringkasan Belanja
                    </h2>

                    <!-- Voucher Input -->
                    <div class="p-3.5 bg-gray-50 border border-gray-200 rounded-2xl">
                        <label for="voucher" class="text-xs font-bold text-gray-700 block mb-2">
                            Punya Kupon Promo?
                        </label>
                        <div class="flex gap-2">
                            <input
                                type="text"
                                id="voucher"
                                placeholder="KODE PROMO"
                                class="w-full text-xs uppercase px-3.5 py-2.5 bg-white border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600"
                            >
                            <button
                                type="button"
                                onclick="alert('Kupon promo akan aktif pada tahap checkout!')"
                                class="px-4 py-2.5 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl active:scale-95 transition"
                            >
                                Pakai
                            </button>
                        </div>
                    </div>

                    <!-- Breakdown -->
                    <div class="space-y-3 text-sm text-gray-600 pt-1">
                        <div class="flex justify-between">
                            <span>Total Item</span>
                            <span class="font-bold text-gray-900">{{ $itemCount }} barang</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Subtotal Barang</span>
                            <span class="font-bold text-gray-900">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Ongkos Kirim</span>
                            <span class="text-xs font-bold text-indigo-800 bg-indigo-100 px-2.5 py-1 rounded-md">
                                Bebas Ongkir
                            </span>
                        </div>
                    </div>

                    <!-- Grand Total -->
                    <div class="pt-5 border-t border-gray-200 flex justify-between items-baseline">
                        <span class="text-base font-extrabold text-gray-950">Total Tagihan</span>
                        <span class="text-2xl sm:text-3xl font-black text-indigo-700">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Checkout Button -->
                    <a
                        href="{{ route('checkout.index') }}"
                        class="w-full py-4 px-6 rounded-2xl font-black text-base text-white bg-indigo-600 hover:bg-indigo-700 active:scale-98 transition-all shadow-md text-center block"
                    >
                        Beli Langsung (Checkout) &rarr;
                    </a>

                    <div class="pt-2 text-center text-xs text-gray-400 font-medium">
                        Transaksi aman & terverifikasi sistem Toko
                    </div>
                </div>

            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-20 bg-white rounded-3xl border border-gray-200 max-w-lg mx-auto p-10 shadow-xs">
                <div class="w-20 h-20 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-black text-gray-950 mb-2">Keranjang Belanja Masih Kosong</h3>
                <p class="text-sm text-gray-500 mb-8 max-w-sm mx-auto">
                    Belum ada barang di dalam keranjang belanjaan Anda. Temukan produk favoritmu sekarang!
                </p>
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center px-7 py-3.5 bg-indigo-600 text-white rounded-2xl text-sm font-black hover:bg-indigo-700 active:scale-95 shadow-md transition-all"
                >
                    Mulai Belanja Sekarang
                </a>
            </div>
        @endif

    </div>
</x-storefront-layout>
