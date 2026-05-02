<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = ['name','price','quantity','discount','final_price', ];

    public function getStatusAttribute()
    {
        if ($this->quantity == 0) {
            return 'Out of Stock';
        } elseif ($this->quantity < 5) {
            return 'Low Stock';
        } else {
            return 'In Stock';
        }
    }
}