<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'quantity'];

    // Relasi: Detail item ini merujuk ke sebuah pesanan
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi: Detail item ini merujuk ke sebuah produk
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
