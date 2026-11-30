<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the shopping cart items.
     */
    public function index(CartService $cartService): View
    {
        $cartItems = $cartService->getItems();
        $total = $cartService->total();
        $itemCount = $cartService->count();

        return view('cart.index', [
            'cartItems' => $cartItems,
            'total' => $total,
            'itemCount' => $itemCount,
        ]);
    }

    /**
     * Add a product to the cart.
     */
    public function store(Request $request, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        try {
            $cartService->add($product, $quantity);

            return back()->with('success', "{$product->name} berhasil ditambahkan ke keranjang belanja!");
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the quantity of a specific cart item.
     */
    public function update(Request $request, int $id, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $cartService->updateQuantity($id, (int) $validated['quantity']);

            return back()->with('success', 'Jumlah barang berhasil diperbarui.');
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove an item from the cart.
     */
    public function destroy(int $id, CartService $cartService): RedirectResponse
    {
        $cartService->remove($id);

        return back()->with('success', 'Barang berhasil dihapus dari keranjang.');
    }
}
