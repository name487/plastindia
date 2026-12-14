<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * List all products with filtering and search
     */
    public function index()
    {
        $query = Product::active()->with('category', 'color');

        // Filter by category_id
        if (request()->has('category_id')) {
            $query->where('category_id', request()->input('category_id'));
        }

        // Search by name, code, or description
        if (request()->has('search')) {
            $search = request()->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(12);

        // Format products with proper image URLs
        $formattedProducts = collect($products->items())->map(function ($product) {
            // Build full image URLs
            $images = is_array($product->images) ? $product->images : json_decode($product->images ?? '[]', true);
            $imageUrls = collect($images)->map(fn($img) => url('storage/' . $img))->toArray();
            $imageUrl = !empty($imageUrls) ? $imageUrls[0] : 'https://via.placeholder.com/300';

            return [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'code' => $product->code,
                'size' => $product->size,
                'qty_per_box' => $product->qty_per_box,
                'price' => $product->price,
                'stock' => $product->stock,
                'rating' => $product->rating ?? 0,
                'imageUrl' => $imageUrl,
                'imageUrls' => $imageUrls,
                'category_id' => $product->category_id,
                'category' => $product->category,
            'color_id' => $product->color_id,
            'color' => $product->color ? ['id' => $product->color->id, 'name' => $product->color->name, 'hex_code' => $product->color->hex_code] : null,
            ];
        })->toArray();

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved',
            'data' => $formattedProducts,
            'pagination' => [
                'total' => $products->total(),
                'per_page' => $products->perPage(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
            ],
        ]);
    }

    /**
     * Get single product
     */
    public function show(Product $product)
    {
        $product->load('category', 'color');

        // Hide inactive products (or products in inactive categories)
        if (!$product->is_active || ($product->category && !$product->category->is_active)) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        // Build full image URLs
        $images = is_array($product->images) ? $product->images : json_decode($product->images ?? '[]', true);
        $imageUrls = collect($images)->map(fn($img) => url('storage/' . $img))->toArray();
        $imageUrl = !empty($imageUrls) ? $imageUrls[0] : 'https://via.placeholder.com/300';

        $formattedProduct = [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'code' => $product->code,
            'size' => $product->size,
            'qty_per_box' => $product->qty_per_box,
            'price' => $product->price,
            'stock' => $product->stock,
            'rating' => $product->rating ?? 0,
            'imageUrl' => $imageUrl,
            'imageUrls' => $imageUrls,
            'category_id' => $product->category_id,
            'category' => $product->category,
            'color_id' => $product->color_id,
            'color' => $product->color ? ['id' => $product->color->id, 'name' => $product->color->name, 'hex_code' => $product->color->hex_code] : null,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved',
            'data' => $formattedProduct,
        ]);
    }
}
