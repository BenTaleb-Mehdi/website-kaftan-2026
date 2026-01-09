<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Measurement extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'shoulder',
        'bust',
        'waist',
        'hips',
        'sleeve_length',
        'sleeve_length',
        'total_height',
        'size', // Added size
        'notes',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
