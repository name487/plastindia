<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * List all categories
     */
    public function index()
    {
        $categories = Category::active()->get();

        return response()->json([
            'success' => true,
            'message' => 'Categories retrieved',
            'data' => $categories,
        ]);
    }
}
