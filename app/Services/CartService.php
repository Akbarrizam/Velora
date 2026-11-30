<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Get or create a consistent session ID for guest carts.
     */
    protected function getSessionId(): string
    {
        if (! Session::has('cart_session_id')) {
            Session::put('cart_session_id', Session::getId() ?: bin2hex(random_bytes(16)));
        }

        return Session::get('cart_session_id');
    }

    /**
     * Build base query for the current customer (auth or guest session).
     */
    protected function query()
    {
        $userId = Auth::id();

        if ($userId) {
            return CartItem::query()->where('user_id', $userId);
        }

        return CartItem::query()->where('session_id', $this->getSessionId());
    }

    /**
     * Retrieve all cart items for the current session/user with products.
     *
     * @return Collection<int, CartItem>
     */
    public function getItems(): Collection
    {
        return $this->query()
            ->with(['product.category'])
            ->get();
    }

    /**
     * Add a product to the cart with the given quantity.
     *
     * @throws \InvalidArgumentException
     */
    public function add(Product $product, int $quantity = 1): CartItem
    {
        if ($quantity < 1) {
            throw new \InvalidArgumentException('Jumlah produk minimal 1.');
        }

        if ($product->stock < $quantity) {
            throw new \InvalidArgumentException("Stok tidak mencukupi (Tersisa {$product->stock} unit).");
        }

        $userId = Auth::id();
        $sessionId = $userId ? null : $this->getSessionId();

        $query = CartItem::query()->where('product_id', $product->id);

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }

        /** @var CartItem|null $existing */
        $existing = $query->first();

        if ($existing) {
            $newQuantity = $existing->quantity + $quantity;

            if ($product->stock < $newQuantity) {
                throw new \InvalidArgumentException("Total pesanan melebihi stok yang tersedia ({$product->stock} unit).");
            }

            $existing->update(['quantity' => $newQuantity]);

            return $existing;
        }

        return CartItem::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);
    }

    /**
     * Update quantity of a cart item.
     *
     * @throws \InvalidArgumentException
     */
    public function updateQuantity(int $cartItemId, int $quantity): CartItem
    {
        /** @var CartItem $item */
        $item = $this->query()->with('product')->findOrFail($cartItemId);

        if ($quantity <= 0) {
            $item->delete();

            return $item;
        }

        if ($item->product->stock < $quantity) {
            throw new \InvalidArgumentException("Stok produk tidak mencukupi (Tersisa {$item->product->stock} unit).");
        }

        $item->update(['quantity' => $quantity]);

        return $item;
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(int $cartItemId): bool
    {
        $item = $this->query()->find($cartItemId);

        if ($item) {
            return (bool) $item->delete();
        }

        return false;
    }

    /**
     * Clear all items in the current cart.
     */
    public function clear(): void
    {
        $this->query()->delete();
    }

    /**
     * Count total unique items in cart.
     */
    public function count(): int
    {
        return (int) $this->query()->sum('quantity');
    }

    /**
     * Calculate grand total price of items in cart.
     */
    public function total(): float
    {
        return (float) $this->getItems()->sum(fn (CartItem $item) => $item->getSubtotal());
    }

    /**
     * Migrate guest session items to authenticated user upon login.
     */
    public function migrateSessionCartToUser(User $user): void
    {
        $sessionId = Session::get('cart_session_id');

        if (! $sessionId) {
            return;
        }

        $sessionItems = CartItem::where('session_id', $sessionId)->get();

        foreach ($sessionItems as $guestItem) {
            $userExistingItem = CartItem::where('user_id', $user->id)
                ->where('product_id', $guestItem->product_id)
                ->first();

            if ($userExistingItem) {
                $userExistingItem->update([
                    'quantity' => $userExistingItem->quantity + $guestItem->quantity,
                ]);
                $guestItem->delete();
            } else {
                $guestItem->update([
                    'user_id' => $user->id,
                    'session_id' => null,
                ]);
            }
        }

        Session::forget('cart_session_id');
    }
}
