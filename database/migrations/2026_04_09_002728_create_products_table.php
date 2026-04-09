<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');           // Tên sản phẩm [cite: 18, 25]
        $table->decimal('price', 15, 2);  // Giá sản phẩm [cite: 19, 26]
        $table->integer('quantity');      // Số lượng [cite: 20]
        $table->string('image')->nullable(); // Ảnh (upload) [cite: 22, 28]
        
        // Thiết lập khóa ngoại liên kết với bảng categories 
        $table->unsignedBigInteger('category_id');
        $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
