<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'unit_price',
        'quantity',
        'delivered_quantity',
        'subtotal',
    ];

    /**
     * Boxes actually delivered. NULL delivered_quantity = delivered in full.
     */
    public function deliveredQty(): int
    {
        return $this->delivered_quantity ?? (int) $this->quantity;
    }

    /**
     * Boxes short-supplied on this order (moved to a backorder).
     */
    public function pendingQty(): int
    {
        return max(0, (int) $this->quantity - $this->deliveredQty());
    }

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
