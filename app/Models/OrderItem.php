<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price'    => 'decimal:2',
    ];

    // Quan hệ

    // Dòng order_item thuộc 1 order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Dòng order_item thuộc 1 product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
