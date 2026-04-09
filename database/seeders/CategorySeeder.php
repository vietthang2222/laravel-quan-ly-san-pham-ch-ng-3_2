<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // Import Model để code ngắn gọn hơn

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sử dụng truncate để làm sạch bảng trước khi seed (tránh trùng lặp nếu chạy lại lệnh)
        // Lưu ý: Chỉ dùng nếu bạn muốn làm mới hoàn toàn danh mục
        // Category::truncate(); 

        $categories = [
            ['name' => 'Điện thoại', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laptop', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Máy tính bảng', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Phụ kiện', 'created_at' => now(), 'updated_at' => now()],
        ];

        Category::insert($categories);
    }
}