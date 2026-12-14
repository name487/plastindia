<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\CartService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(private CartService $cartService)
    {
    }

    public function index(Request $request)
    {
        $categoryId = $request->query('category');
        $categories = Category::active()->get();
        $currentCategory = null;

        if ($categoryId) {
            $currentCategory = Category::active()->findOrFail($categoryId);
            $products = $currentCategory->products()->active()->with('category', 'color')->paginate(12)->withQueryString();
        } else {
            $products = Product::active()->with('category', 'color')->paginate(12)->withQueryString();
        }

        // Get cart to show quantities for products already in cart
        $cart = $this->cartService->getCart();
        $cartItems = $cart->items->keyBy('product_id');

        return view('products', compact('products', 'categories', 'currentCategory', 'cartItems'));
    }

    public function about()
    {
        return view('about');
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function terms()
    {
        return view('terms');
    }


    public function search(Request $request)
    {
        $query = $request->input('q');
        $categoryId = $request->input('category');
        $categories = Category::active()->get();
        $currentCategory = null;

        $productsQuery = Product::active()->with('category', 'color')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('code', 'like', "%{$query}%")
                  ->orWhere('size', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            });

        // Filter by category if provided
        if ($categoryId) {
            $currentCategory = Category::active()->findOrFail($categoryId);
            $productsQuery->where('category_id', $categoryId);
        }

        $products = $productsQuery->paginate(12)->withQueryString();

        // Get cart to show quantities for products already in cart
        $cart = $this->cartService->getCart();
        $cartItems = $cart->items->keyBy('product_id');

        return view('products', compact('products', 'categories', 'currentCategory', 'query', 'cartItems'));
    }
}
