<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartService
{
    /**
     * Get or create cart for current user/guest
     */
    public function getCart()
    {
        if (Auth::check()) {
            return Auth::user()->cart ?? Cart::create(['user_id' => Auth::id()]);
        }

        $sessionId = session('cart_session_id');
        if (!$sessionId) {
            $sessionId = bin2hex(random_bytes(16));
            session(['cart_session_id' => $sessionId]);
        }

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    /**
     * Add product to cart
     */
    public function addItem(Product $product, int $quantity = 1)
    {
        $cart = $this->getCart();

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->update(['quantity' => $item->quantity + $quantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
            ]);
        }

        return $cart;
    }

    /**
     * Update cart item quantity
     */
    public function updateItem(CartItem $item, int $quantity)
    {
        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $quantity]);
        }

        return $this->getCart();
    }

    /**
     * Remove item from cart
     */
    public function removeItem(CartItem $item)
    {
        $item->delete();
        return $this->getCart();
    }

    /**
     * Clear all items from cart
     */
    public function clear()
    {
        $cart = $this->getCart();
        $cart->items()->delete();
        return $cart;
    }

    /**
     * Merge guest cart to user cart on login
     */
    public function mergeGuestCart($user)
    {
        $sessionId = session('cart_session_id');
        if (!$sessionId) {
            return;
        }

        $guestCart = Cart::where('session_id', $sessionId)->first();
        if (!$guestCart || $guestCart->items->isEmpty()) {
            return;
        }

        $userCart = $user->cart ?? Cart::create(['user_id' => $user->id]);

        foreach ($guestCart->items as $item) {
            $existingItem = $userCart->items()->where('product_id', $item->product_id)->first();
            if ($existingItem) {
                $existingItem->update(['quantity' => $existingItem->quantity + $item->quantity]);
            } else {
                $userCart->items()->create($item->only(['product_id', 'quantity', 'unit_price']));
            }
        }

        $guestCart->delete();
        session()->forget('cart_session_id');
    }

    /**
     * Calculate cart totals
     */
    public function getCartTotals()
    {
        $cart = $this->getCart();
        $subtotal = $cart->getTotal();
        $shipping = $subtotal > 500 ? 0 : 50;
        $total = $subtotal + $shipping;

        return [
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'itemCount' => $cart->getItemCount(),
        ];
    }
}
