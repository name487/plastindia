<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /**
     * GST rate applied once an order is confirmed (18%).
     */
    public const GST_RATE = 0.18;

    /**
     * Statuses at (and beyond) which 18% GST becomes applicable.
     */
    public const GST_STATUSES = ['confirmed', 'shipped', 'delivered'];

    protected $fillable = [
        'order_number',
        'user_id',
        'status',
        'payment_method',
        'payment_status',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'shipping_zip',
        'shipping_phone',
        'subtotal',
        'shipping_fee',
        'total_amount',
        'pi_file',
        'pi_link',
        'invoice_file',
        'invoice_link',
        'docket_file',
        'docket_link',
        'notes',
    ];

    /**
     * Prefix of the note on a backorder; marks it as already paid
     * (the amount was paid on the original order).
     */
    public const PAID_NOTE_PREFIX = 'PAID';

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Backorder created for short supply; its amount was paid on the original order.
     * Used to label backorders in the admin list.
     */
    public function isPaidBackorder(): bool
    {
        return str_starts_with((string) $this->notes, self::PAID_NOTE_PREFIX);
    }

    /**
     * Append a dated line to the order notes.
     */
    public function addNote(string $text): void
    {
        $line = now()->format('d M Y') . ': ' . $text;
        $this->update(['notes' => $this->notes ? $this->notes . "\n" . $line : $line]);
    }

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * GST rate as a fraction. GST is always calculated at 18%.
     */
    public function gstRate(): float
    {
        return self::GST_RATE;
    }

    /**
     * GST amount in currency — always 18% of the net subtotal.
     * Always calculated so the admin can see it at every stage.
     */
    public function gstAmount(): float
    {
        return round((float) $this->subtotal * self::GST_RATE, 2);
    }

    /**
     * Full invoice total: net subtotal + 18% GST.
     */
    public function grandTotal(): float
    {
        return round((float) $this->subtotal + $this->gstAmount(), 2);
    }

    /**
     * Whether GST is billed to (and shown to) the customer yet.
     * GST becomes payable by the customer once the order is confirmed.
     */
    public function gstBillable(): bool
    {
        return in_array($this->status, self::GST_STATUSES, true);
    }

    /**
     * Amount currently payable by the customer.
     * GST is only added once the order is confirmed.
     */
    public function customerTotal(): float
    {
        return $this->gstBillable()
            ? $this->grandTotal()
            : round((float) $this->subtotal, 2);
    }
}
