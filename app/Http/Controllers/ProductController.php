<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Hiển thị danh sách sản phẩm (Yêu cầu 2.1b, 3.1, 3.2, 3.4)
    public function index(Request $request)
    {
        // Sử dụng with('category') để tránh lỗi N+1 query
        $query = Product::with('category');

        // Tìm kiếm theo tên (Yêu cầu 3.1)
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sắp xếp theo giá (Yêu cầu 3.2)
        if ($request->sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        }

        // Phân trang (Yêu cầu 2.1b) 
        $products = $query->paginate(5);

        return view('products.index', compact('products'));
    }

    // Hiển thị form thêm (Yêu cầu 2.1a)
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // Lưu sản phẩm mới (Yêu cầu 2.1a, 3.3)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // Xử lý lưu ảnh vào storage
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        // Thông báo thành công (Yêu cầu 2.4)
        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    // --- BỔ SUNG HÀM EDIT (Yêu cầu 2.1c) ---
    public function edit(Product $product)
    {
        $categories = Category::all();
        // Trả về view edit cùng với dữ liệu sản phẩm hiện tại và danh sách danh mục
        return view('products.edit', compact('product', 'categories'));
    }

    // --- BỔ SUNG HÀM UPDATE (Yêu cầu 2.1c) ---
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // image là không bắt buộc khi sửa
        ]);

        $data = $request->all();

        // Xử lý nếu người dùng có upload ảnh mới
        if ($request->hasFile('image')) {
            // 1. Xóa ảnh cũ trong storage để tránh rác dữ liệu
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // 2. Lưu ảnh mới
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        // Thông báo cập nhật thành công (Yêu cầu 2.4)
        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // Hiển thị Dashboard (Yêu cầu 2.5)
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $latestProducts = Product::latest()->take(5)->get();

        return view('dashboard', compact('totalProducts', 'totalCategories', 'latestProducts'));
    }

    // Xóa sản phẩm (Yêu cầu 2.1d)
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Xóa sản phẩm thành công!');
    }
}