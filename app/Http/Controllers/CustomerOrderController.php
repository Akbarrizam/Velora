<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    /**
     * Tampilkan daftar seluruh pesanan milik pengguna yang sedang login.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $query = $user->orders()->with(['items.product'])->latest();

        $currentStatus = $request->query('status');
        $validStatuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];

        if ($currentStatus && in_array($currentStatus, $validStatuses, true)) {
            $query->where('status', $currentStatus);
        }

        $search = $request->query('search');
        if ($search) {
            $query->where('order_number', 'like', "%{$search}%");
        }

        // Hitung jumlah pesanan untuk setiap tab status
        $baseCountsQuery = $user->orders();
        $counts = [
            'all' => (clone $baseCountsQuery)->count(),
            'pending' => (clone $baseCountsQuery)->where('status', 'pending')->count(),
            'processing' => (clone $baseCountsQuery)->where('status', 'processing')->count(),
            'shipped' => (clone $baseCountsQuery)->where('status', 'shipped')->count(),
            'completed' => (clone $baseCountsQuery)->where('status', 'completed')->count(),
            'cancelled' => (clone $baseCountsQuery)->where('status', 'cancelled')->count(),
        ];

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'currentStatus' => $currentStatus ?? 'all',
            'search' => $search,
        ]);
    }

    /**
     * Tampilkan rincian dan status pelacakan pesanan tertentu.
     */
    public function show(string $orderNumber): View|RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product'])
            ->firstOrFail();

        // Otorisasi: Pastikan pesanan milik pengguna yang sedang login (kecuali admin)
        if (Auth::check()) {
            if ($order->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
                abort(403, 'Anda tidak memiliki hak akses untuk melihat pesanan ini.');
            }
        } else {
            // Jika guest mengakses langsung via URL tanpa login
            return redirect()->route('orders.track')->with([
                'order_number' => $orderNumber,
                'info' => 'Silakan masukkan email pemesanan untuk membuka rincian pesanan Anda.',
            ]);
        }

        return view('orders.show', [
            'order' => $order,
            'isTracking' => false,
        ]);
    }

    /**
     * Halaman pelacakan pesanan publik (untuk guest maupun pengguna terdaftar).
     */
    public function track(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('POST') || ($request->has('order_number') && $request->has('customer_email'))) {
            $validated = $request->validate([
                'order_number' => ['required', 'string', 'max:50'],
                'customer_email' => ['required', 'email', 'max:100'],
            ]);

            $order = Order::where('order_number', trim($validated['order_number']))
                ->where('customer_email', trim($validated['customer_email']))
                ->with(['items.product'])
                ->first();

            if (! $order) {
                return back()
                    ->withInput()
                    ->with('error', 'Pesanan tidak ditemukan. Mohon periksa kembali Nomor Pesanan dan Email Anda.');
            }

            return view('orders.show', [
                'order' => $order,
                'isTracking' => true,
            ]);
        }

        return view('orders.track');
    }
}
