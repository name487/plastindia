<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cartService)
    {
    }

    /**
     * Display cart
     */
    public function index(Request $request)
    {
        $cart = $this->cartService->getCart();
        $totals = $this->cartService->getCartTotals();

        return view('cart.index', [
            'cart' => $cart,
            'totals' => $totals,
        ]);
    }

    /**
     * Add item to cart (works for both guest and authenticated users)
     */
    public function add(Request $request, Product $product)
    {
        try {
            // Block inactive products (or products in inactive categories)
            if (!$product->is_active || ($product->category && !$product->category->is_active)) {
                throw new \Exception('This product is currently unavailable.');
            }

            $quantity = (int) $request->input('quantity', 1);
            $quantity = max(1, $quantity);

            $this->cartService->addItem($product, $quantity);

            // Return JSON for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Product added to cart!'
                ]);
            }

            return back()->with('success', 'Product added to cart!');
        } catch (\Exception $e) {
            // Return JSON error for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update cart item
     */
    public function update(Request $request, CartItem $item)
    {
        $cart = $this->cartService->getCart();

        // Verify the item belongs to this cart
        if ($item->cart_id !== $cart->id) {
            abort(403, 'Unauthorized');
        }

        $quantity = (int) $request->input('quantity', 1);
        $this->cartService->updateItem($item, $quantity);

        return back()->with('success', 'Cart updated!');
    }

    /**
     * Remove item from cart
     */
    public function remove(CartItem $item)
    {
        $cart = $this->cartService->getCart();

        // Verify the item belongs to this cart
        if ($item->cart_id !== $cart->id) {
            abort(403, 'Unauthorized');
        }

        $this->cartService->removeItem($item);

        return back()->with('success', 'Item removed from cart!');
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        $this->cartService->clear();

        return back()->with('success', 'Cart cleared!');
    }

    /**
     * Get cart count (API endpoint)
     */
    public function count()
    {
        $cart = $this->cartService->getCart();
        $count = $cart->items->count(); // Count of products, not total quantity

        return response()->json([
            'count' => $count,
            'items' => $cart->items->count(),
        ]);
    }
}
