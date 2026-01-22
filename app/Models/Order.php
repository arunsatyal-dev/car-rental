<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'customer_name',
        'email',
        'phone',
        'pickup_time',
        'status',
        'total',
        'notes',
        'meta',
    ];

    protected $casts = [
        'pickup_time' => 'datetime',
        'meta' => 'array',
        'total' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
