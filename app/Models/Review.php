<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'product_id',
        'user_id',
        'order_id',
        'rating',
        'comment',
        'status',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // Review thuộc 1 sản phẩm
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Review thuộc 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Review thuộc 1 order (nullable)
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
