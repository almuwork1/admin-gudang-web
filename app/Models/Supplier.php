<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = ['supplier_name', 'phone', 'address'];

    // Relasi: Satu supplier bisa terlibat di banyak mutasi barang masuk
    public function stockMutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }
}
