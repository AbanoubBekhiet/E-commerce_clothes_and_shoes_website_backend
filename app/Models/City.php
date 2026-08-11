<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = [
        'name',
        'shipping_price',
        'allowed_shipping',
    ];

    public function profiles()
    {
        return $this->hasMany(Profile::class);
    }

}
