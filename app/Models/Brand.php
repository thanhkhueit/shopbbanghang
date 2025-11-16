<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $table = 'brands';

    protected $fillable = [
        'name',
        'image',
    ];

    // 1 brand có nhiều sản phẩm
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
