<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Khai báo các cột được phép insert/update (Yêu cầu 2.1a)
    protected $fillable = [
        'name', 
        'price', 
        'quantity', 
        'image', 
        'category_id'
    ];

    /**
     * Quan hệ: Một Sản phẩm thuộc về một Danh mục (n - 1)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}