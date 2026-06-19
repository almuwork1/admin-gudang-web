<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'tracking_number', 'reason', 'item_condition', 'action_taken', 'user_id'
    ];

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
