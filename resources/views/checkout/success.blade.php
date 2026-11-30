<x-storefront-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- Success Header Card -->
        <div class="text-center mb-10">
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-sm animate-pulse-subtle">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                </svg>
            </div>
            <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-black uppercase tracking-wider rounded-full mb-3">
                Pesanan Berhasil Diterima
            </span>
            <h1 class="text-3xl sm:text-4xl font-black text-gray-950 tracking-tight mb-2">
                Terima Kasih Atas Pesanan Anda!
            </h1>
            <p class="text-sm sm:text-base text-gray-600 max-w-xl mx-auto">
                Invoice telah kami buat dan detail pesanan telah dikirimkan ke <strong class="text-gray-900 font-bold">{{ $order->customer_email }}</strong>.
            </p>
        </div>

        <!-- Order Number & Status Billboard -->
        <div class="bg-gradient-to-r from-indigo-900 via-violet-900 to-indigo-950 text-white rounded-3xl p-6 sm:p-8 mb-8 shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold text-indigo-200 uppercase tracking-wider block">Nomor Pesanan</span>
                <span class="text-2xl sm:text-3xl font-black tracking-wider block mt-1 text-white">{{ $order->order_number }}</span>
                <span class="text-xs text-indigo-300 mt-1 block">Waktu: {{ $order->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
            <div class="text-center sm:text-right">
                <span class="text-xs font-bold text-indigo-200 uppercase tracking-wider block">Status Pesanan</span>
                <span class="inline-block mt-1 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-md border border-white/20">
                    {{ $order->status_label }}
                </span>
            </div>
        </div>

        <!-- Payment Instructions Box -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 mb-8 shadow-xs">
            <h2 class="text-lg font-black text-gray-950 mb-4 pb-3 border-b border-gray-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                </svg>
                <span>Instruksi Pembayaran: {{ $order->payment_method_label }}</span>
            </h2>

            @if ($order->payment_method === 'manual_bank_transfer')
                <div class="space-y-4">
                    <p class="text-sm text-gray-600">
                        Silakan transfer sesuai nominal total pembayaran ke salah satu rekening resmi <strong class="text-gray-900 font-bold">Velora</strong> berikut:
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Rekening BCA -->
                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-black text-blue-700 bg-blue-100 px-2 py-0.5 rounded">BANK BCA</span>
                                <p class="text-lg font-black text-gray-950 tracking-wider mt-1.5">8271-9920-112</p>
                                <p class="text-xs text-gray-500">a.n. PT Velora Retail Nusantara</p>
                            </div>
                        </div>

                        <!-- Rekening Mandiri -->
                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-black text-amber-700 bg-amber-100 px-2 py-0.5 rounded">BANK MANDIRI</span>
                                <p class="text-lg font-black text-gray-950 tracking-wider mt-1.5">137-00-1928374-1</p>
                                <p class="text-xs text-gray-500">a.n. PT Velora Retail Nusantara</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl text-xs sm:text-sm text-amber-900 space-y-1">
                        <p class="font-bold">Total yang harus ditransfer:</p>
                        <p class="text-2xl font-black text-amber-950">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        <p class="text-xs text-amber-800">Harap cantumkan nomor pesanan <strong>{{ $order->order_number }}</strong> pada berita transfer.</p>
                    </div>
                </div>
            @elseif ($order->payment_method === 'qris')
                <div class="text-center py-4 space-y-4">
                    <p class="text-sm text-gray-600">
                        Scan kode QRIS di bawah ini menggunakan aplikasi mobile banking atau e-wallet pilihan Anda:
                    </p>

                    <div class="inline-block p-4 bg-white border-2 border-indigo-600 rounded-3xl shadow-sm">
                        <!-- Mock QR Visual -->
                        <div class="w-48 h-48 bg-slate-900 rounded-2xl flex flex-col items-center justify-center text-white p-4">
                            <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                            </svg>
                            <span class="text-xs font-bold tracking-widest uppercase mt-2">QRIS VELORA</span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs text-gray-500 block">Total Pembayaran:</span>
                        <span class="text-2xl font-black text-indigo-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            @else
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-900 space-y-1">
                    <p class="font-bold text-base">Metode Pembayaran COD (Bayar di Tempat)</p>
                    <p class="text-sm">Siapkan uang tunai sebesar <strong class="text-emerald-950 font-black">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat kurir mengantarkan paket ke alamat Anda.</p>
                </div>
            @endif
        </div>

        <!-- Order Details & Shipping Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <!-- Shipping Info -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-xs">
                <h3 class="text-base font-bold text-gray-900 pb-3 border-b border-gray-100 mb-4">
                    Alamat Pengiriman
                </h3>
                <div class="text-sm text-gray-700 space-y-2">
                    <p><strong class="text-gray-950 font-bold">{{ $order->customer_name }}</strong> ({{ $order->customer_phone }})</p>
                    <p class="text-gray-600 leading-relaxed">{{ $order->shipping_address }}</p>
                    <p class="text-gray-600">{{ $order->shipping_city }} {{ $order->shipping_postal_code ? '- ' . $order->shipping_postal_code : '' }}</p>
                    <div class="pt-2 border-t border-gray-100">
                        <span class="text-xs text-gray-400 block">Layanan Ekspedisi:</span>
                        <span class="font-bold text-indigo-700">{{ $order->shipping_method }}</span>
                    </div>
                </div>
            </div>

            <!-- Price Summary -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-xs">
                <h3 class="text-base font-bold text-gray-900 pb-3 border-b border-gray-100 mb-4">
                    Rincian Tagihan
                </h3>
                <div class="space-y-2.5 text-sm text-gray-600">
                    <div class="flex justify-between">
                        <span>Subtotal Barang ({{ $order->items->count() }} item)</span>
                        <span class="font-bold text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Biaya Pengiriman</span>
                        <span class="font-bold text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-3 border-t border-gray-200 flex justify-between items-baseline">
                        <span class="font-bold text-gray-950">Total Tagihan</span>
                        <span class="text-xl font-black text-indigo-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ordered Items Table -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-xs mb-10">
            <h3 class="text-base font-bold text-gray-900 pb-3 border-b border-gray-100 mb-4">
                Barang yang Dipesan
            </h3>
            <div class="divide-y divide-gray-100">
                @foreach ($order->items as $item)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center shrink-0">
                                @if ($item->product?->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">{{ $item->product_name }}</h4>
                                <span class="text-xs text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <span class="font-bold text-gray-950 text-sm">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a
                href="{{ route('home') }}"
                class="w-full sm:w-auto px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-base rounded-2xl shadow-md active:scale-95 transition-all text-center"
            >
                &larr; Lanjut Belanja di Velora
            </a>
            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="w-full sm:w-auto px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-base rounded-2xl active:scale-95 transition-all text-center"
                >
                    Lihat Dashboard Saya
                </a>
            @endauth
        </div>

    </div>
</x-storefront-layout>
