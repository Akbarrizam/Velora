<?php

namespace App\View\Components;

use App\Services\CartService;
use Illuminate\View\Component;
use Illuminate\View\View;

class StorefrontLayout extends Component
{
    public int $cartCount = 0;

    public function __construct(CartService $cartService)
    {
        $this->cartCount = $cartService->count();
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.storefront', [
            'cartCount' => $this->cartCount,
        ]);
    }
}
