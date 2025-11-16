<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Bảng products
    protected $table = 'products';

    // Các cột cho phép fill
    protected $fillable = [
        'name',
        'slug',              // 👈 nhớ có cột slug trong DB
        'price',
        'old_price',
        'image',
        'description',
        'stock',
        'sku',
        'discount',
        'brand_id',
        'category_id',
        'sold_count',
        'is_featured',
        'is_flashsale',
        'flashsale_ends_at',
    ];

    // Ép kiểu cho 1 số cột
    protected $casts = [
        'price'            => 'decimal:2',
        'old_price'        => 'decimal:2',
        'discount'         => 'decimal:2',
        'is_featured'      => 'boolean',
        'is_flashsale'     => 'boolean',
        'flashsale_ends_at'=> 'datetime',
    ];

    /*
     * ❗ LƯU Ý QUAN TRỌNG:
     * Nếu file cũ của em có hàm:
     *
     * public function getRouteKeyName()
     * {
     *     return 'slug';
     * }
     *
     * thì NHẤT ĐỊNH phải xoá. Đoạn code trên đã bỏ rồi.
     */

    // Quan hệ với Brand
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    // Quan hệ với Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Quan hệ comment (đánh giá sản phẩm)
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Quan hệ wishlist (sản phẩm yêu thích)
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
