<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create order from cart
     */
    public function createOrder($cartItems, $shippingData, $paymentMethod)
    {
        return DB::transaction(function () use ($cartItems, $shippingData, $paymentMethod) {
            $subtotal = $cartItems->sum(fn($item) => $item->unit_price * ($item->product->qty_per_box ?? 1) * $item->quantity);
            $shipping = $subtotal > 500 ? 0 : 50;
            $total = $subtotal + $shipping;

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $this->generateOrderNumber(),
                'status' => 'pending',
                'payment_method' => $paymentMethod,
                'shipping_address' => $shippingData['address'],
                'shipping_city' => $shippingData['city'],
                'shipping_state' => $shippingData['state'],
                'shipping_zip' => $shippingData['zip'],
                'shipping_phone' => $shippingData['phone'],
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total_amount' => $total,
            ]);

            foreach ($cartItems as $item) {
                $perBox = $item->product->qty_per_box ?? 1;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'unit_price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->unit_price * $perBox * $item->quantity,
                ]);
            }

            return $order;
        });
    }

    /**
     * Generate unique order number
     */
    private function generateOrderNumber()
    {
        $prefix = 'ORD-' . now()->format('Ymd') . '-';
        $suffix = strtoupper(bin2hex(random_bytes(4)));
        return $prefix . $suffix;
    }

    /**
     * Update order status
     */
    public function updateStatus(Order $order, $status)
    {
        $validStatuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];

        if (!in_array($status, $validStatuses)) {
            throw new \InvalidArgumentException("Invalid status: $status");
        }

        $order->update(['status' => $status]);
        return $order;
    }

    /**
     * Cancel order if possible
     */
    public function cancel(Order $order)
    {
        if (in_array($order->status, ['shipped', 'delivered', 'cancelled'])) {
            throw new \Exception("Cannot cancel order in {$order->status} status");
        }

        return $this->updateStatus($order, 'cancelled');
    }
}
