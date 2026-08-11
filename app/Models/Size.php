<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    protected $fillable = [
        'name',
        'size_from',
        'size_to',
    ];

    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
