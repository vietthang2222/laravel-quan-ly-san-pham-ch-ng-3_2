<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Cho phép nạp dữ liệu hàng loạt cho cột name
    protected $fillable = ['name'];

    /**
     * Quan hệ: Một Danh mục có nhiều Sản phẩm (1 - n)
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}