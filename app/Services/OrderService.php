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
                'shipping_fee' => 0,
                'total_amount' => $subtotal,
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
     * Create a follow-up order for quantities short-supplied on an order.
     * The new order is placed for the same customer with status "pending"
     * and holds the shortfall of each item. Its note marks it PAID and names
     * the original order (the amount was already paid there); the original
     * order gets a note naming the new order.
     *
     * @param  \App\Models\Order  $parent
     * @param  array  $items  each row: product_id, product_name, unit_price, quantity, subtotal
     * @return \App\Models\Order
     */
    public function createBackorder(Order $parent, array $items)
    {
        return DB::transaction(function () use ($parent, $items) {
            $subtotal = array_sum(array_column($items, 'subtotal'));

            $order = Order::create([
                'user_id' => $parent->user_id,
                'order_number' => $this->generateOrderNumber(),
                'status' => 'pending',
                'payment_method' => $parent->payment_method,
                'payment_status' => 'paid',
                'shipping_address' => $parent->shipping_address,
                'shipping_city' => $parent->shipping_city,
                'shipping_state' => $parent->shipping_state,
                'shipping_zip' => $parent->shipping_zip,
                'shipping_phone' => $parent->shipping_phone,
                'subtotal' => $subtotal,
                'shipping_fee' => 0,
                'total_amount' => $subtotal,
                'notes' => Order::PAID_NOTE_PREFIX . " - Backorder of {$parent->order_number} (amount already paid on original order)",
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            $moved = implode(', ', array_map(
                fn ($item) => "{$item['product_name']} x {$item['quantity']} box",
                $items
            ));
            $parent->addNote("Short supply: {$moved} moved to new order {$order->order_number} (deliver later, paid)");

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
