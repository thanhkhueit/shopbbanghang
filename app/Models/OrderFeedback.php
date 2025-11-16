<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderFeedback extends Model
{
    use HasFactory;

    protected $table = 'order_feedbacks';

    protected $fillable = [
        'order_id',
        'user_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // Feedback thuộc 1 order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Feedback thuộc 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
