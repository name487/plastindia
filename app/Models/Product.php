<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'code',
        'qty_per_box',
        'size',
        'description',
        'price',
        'category_id',
        'color_id',
        'images',
        'is_active',
    ];

    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function color()
    {
        return $this->belongsTo(Color::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->whereHas('category', fn($q) => $q->where('is_active', true));
    }
}
