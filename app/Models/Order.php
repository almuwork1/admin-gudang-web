<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_name',
        'shipping_address',
        'status',
        'user_id'
    ];

    // Relasi: Pesanan diproses oleh seorang user/admin
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu pesanan bisa berisi banyak produk jualan
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi: Satu pesanan bisa memiliki maksimal satu catatan retur/cancel
    public function packageReturn(): HasOne
    {
        return $this->hasOne(PackageReturn::class);
    }
}
