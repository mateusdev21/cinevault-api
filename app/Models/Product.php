<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    protected $fillable = [
        'title',
        'genre',
        'release_year',
        'rental_price_per_day',
        'stock_total',
        'stock_available',
        'description',
        'cover_image_url',
    ];

    protected static function booted()
    {
        static::creating(function ($product) {
            $product->stock_available = $product->stock_total;
        });
    }

    public function rentalItems()
    {
        return $this->hasMany(RentalItem::class);
    }
}
