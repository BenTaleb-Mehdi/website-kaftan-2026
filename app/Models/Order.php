<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'total_price',
        'status',
    ];

    public function measurement()
    {
        return $this->hasOne(Measurement::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
