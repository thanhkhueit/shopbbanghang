<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'total',
        'status',
        'payment_method',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    // Quan hệ

    // Đơn hàng thuộc 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Đơn hàng có nhiều item
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Đơn hàng có nhiều comment
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Đơn hàng có nhiều review
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Đơn hàng có nhiều feedback
    public function feedbacks()
    {
        return $this->hasMany(OrderFeedback::class);
    }
}
