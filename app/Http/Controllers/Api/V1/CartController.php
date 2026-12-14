<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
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
     * Get cart items
     */
    public function index()
    {
        $cart = $this->cartService->getCart();
        $totals = $this->cartService->getCartTotals();

        return response()->json([
            'success' => true,
            'message' => 'Cart retrieved',
            'data' => [
                'cart' => $cart,
                'items' => $cart->items,
                'totals' => $totals,
            ],
        ]);
    }

    /**
     * Add item to cart
     */
    public function add(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1',
            ]);

            $product = Product::find($validated['product_id']);
            $this->cartService->addItem($product, $validated['quantity']);

            $cart = $this->cartService->getCart();
            $totals = $this->cartService->getCartTotals();

            return response()->json([
                'success' => true,
                'message' => 'Item added to cart',
                'data' => [
                    'cart' => $cart,
                    'totals' => $totals,
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, CartItem $item)
    {
        try {
            $validated = $request->validate([
                'quantity' => 'required|integer|min:1',
            ]);

            $this->cartService->updateItem($item, $validated['quantity']);
            $cart = $this->cartService->getCart();
            $totals = $this->cartService->getCartTotals();

            return response()->json([
                'success' => true,
                'message' => 'Cart updated',
                'data' => [
                    'cart' => $cart,
                    'totals' => $totals,
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Remove item from cart
     */
    public function remove(CartItem $item)
    {
        $this->cartService->removeItem($item);
        $cart = $this->cartService->getCart();
        $totals = $this->cartService->getCartTotals();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'data' => [
                'cart' => $cart,
                'totals' => $totals,
            ],
        ]);
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        $this->cartService->clear();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared',
            'data' => [],
        ]);
    }
}
