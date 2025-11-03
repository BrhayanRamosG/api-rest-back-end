<?php

namespace App\Models;

use Carbon\Carbon;
use MongoDB\Laravel\Eloquent\Model;

class Product extends Model
{
    protected $collection = 'products';
    protected $fillable = ['code', 'name', 'price', 'brand', 'date'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->date)) {
                $product->date = Carbon::now()->format('d/m/Y H:i');
            }
        });
    }
}
