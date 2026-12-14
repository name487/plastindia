<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'session_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getTotal()
    {
        return $this->items->sum(fn($item) => $item->unit_price * ($item->product?->qty_per_box ?? 1) * $item->quantity);
    }

    public function getItemCount()
    {
        return $this->items->sum('quantity');
    }
}
