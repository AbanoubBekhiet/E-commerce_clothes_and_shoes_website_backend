<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favourit extends Model
{
    protected $fillable = [
        'user_id',
        'product_variant_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product_variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
