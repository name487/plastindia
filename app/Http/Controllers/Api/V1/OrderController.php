<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService
    ) {
    }

    /**
     * Create order from items array
     * Items format: [{"id": 1, "qty": 10}, {"id": 2, "qty": 5}]
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();

            $validated = $request->validate([
                'items' => 'required|array|min:1',
                'items.*.id' => 'required|integer|exists:products,id',
                'items.*.qty' => 'required|integer|min:1',
            ]);

            // Get products from items array
            $productIds = collect($validated['items'])->pluck('id')->unique()->toArray();
            $products = \App\Models\Product::whereIn('id', $productIds)->get();

            // Create cart items from products
            $cartItems = collect($validated['items'])->map(function ($item) use ($products) {
                $product = $products->find($item['id']);
                if (!$product) {
                    throw new \Exception("Product {$item['id']} not found");
                }

                return (object) [
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'unit_price' => $product->price,
                    'product' => $product,
                ];
            });

            // Use user's delivery address from profile
            $orderData = [
                'address' => $user->delivery_address ?? 'N/A',
                'city' => 'N/A',
                'state' => 'N/A',
                'zip' => 'N/A',
                'phone' => $user->mobile_number ?? 'N/A',
            ];

            // Create order with COD payment
            $order = $this->orderService->createOrder(
                $cartItems,
                $orderData,
                'cod'
            );

            $order->load('items');

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'created_at' => $order->created_at,
                    'delivery_address' => $order->shipping_address,
                    'notes' => '',
                    'total' => (float) $order->total_amount,
                    'items' => $order->items->map(function ($item) {
                        return [
                            'product_name' => $item->product_name,
                            'qty' => (int) $item->quantity,
                            'price' => (float) $item->unit_price,
                        ];
                    })->toArray(),
                ],
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 400);
        }
    }

    /**
     * List user orders
     */
    public function index()
    {
        $orders = Auth::user()->orders()->with('items')->latest()->paginate(10);

        $formattedOrders = collect($orders->items())->map(function ($order) {
            $totalQty = $order->items->sum('quantity');
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'created_at' => $order->created_at,
                'items_count' => $order->items->count(),
                'total' => (int) $totalQty,
            ];
        })->toArray();

        return response()->json([
            'success' => true,
            'message' => 'Orders retrieved',
            'data' => $formattedOrders,
            'pagination' => [
                'total' => $orders->total(),
                'per_page' => $orders->perPage(),
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
            ],
        ]);
    }

    /**
     * Get order details
     */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
                'errors' => [],
            ], 403);
        }

        $order->load('items');
        $totalQty = $order->items->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Order retrieved',
            'data' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'created_at' => $order->created_at,
                'delivery_address' => $order->shipping_address,
                'notes' => '',
                'total' => (int) $totalQty,
                'items' => $order->items->map(function ($item) {
                    return [
                        'product_name' => $item->product_name,
                        'qty' => (int) $item->quantity,
                    ];
                })->toArray(),
                // External document links
                'pi_link' => $order->pi_link ?? null,
                'invoice_link' => $order->invoice_link ?? null,
                'docket_link' => $order->docket_link ?? null,
                // Uploaded file URLs
                'pi_file' => $order->pi_file ? url('public/' . $order->pi_file) : null,
                'invoice_file' => $order->invoice_file ? url('public/' . $order->invoice_file) : null,
                'docket_file' => $order->docket_file ? url('public/' . $order->docket_file) : null,
            ],
        ]);
    }

    /**
     * Cancel order (only allowed when status is pending)
     */
    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
                'errors' => [],
            ], 403);
        }

        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Order can only be cancelled when status is pending.',
                'errors' => [],
            ], 400);
        }

        try {
            $order->update(['status' => 'cancelled']);

            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully',
                'data' => ['id' => $order->id, 'status' => $order->status],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => [],
            ], 400);
        }
    }
}
