<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes; // 1. Import ini

class Product extends Model
{

    use SoftDeletes; // 2. Pasang di sini

    protected $fillable = [
        'category_id',
        'sku',
        'product_name',
        'brand',
        'size',
        'unit',
        'stock',
        'price'
    ];

    protected $dates = ['deleted_at'];
    // Relasi: Produk terikat ke satu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Produk bisa ada di banyak detail pesanan
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi: Produk memiliki banyak riwayat mutasi stok
    public function stockMutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }
}
