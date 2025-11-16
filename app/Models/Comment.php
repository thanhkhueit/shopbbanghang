<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $table = 'comments';

    protected $fillable = [
        'user_id',
        'order_id',
        'product_id',
        'content',
        'rating',
        'approved',
    ];

    protected $casts = [
        'rating'   => 'integer',
        'approved' => 'boolean',
    ];

    // Comment thuộc 1 user (có thể null nếu user_id null)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Comment thuộc 1 order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Comment thuộc 1 product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
