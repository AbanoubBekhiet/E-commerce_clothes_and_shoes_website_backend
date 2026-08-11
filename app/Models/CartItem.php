<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_variant_id',
        'price_at_addition',
        'quantity',
        'total_product_price'
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product_variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
