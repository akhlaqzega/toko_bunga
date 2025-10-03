<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'payment_method', // <-- TAMBAHKAN INI
        'shipping_address',
    ];

    // Relasi: Satu Order dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu Order punya banyak Item
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
