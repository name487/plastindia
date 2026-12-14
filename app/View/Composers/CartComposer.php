<?php

namespace App\View\Composers;

use App\Services\CartService;
use Illuminate\View\View;

class CartComposer
{
    public function __construct(private CartService $cartService)
    {
    }

    /**
     * Bind data to the view
     */
    public function compose(View $view)
    {
        $cart = $this->cartService->getCart();
        $cartCount = $cart->items->sum('quantity');

        $view->with('cartCount', $cartCount);
    }
}
