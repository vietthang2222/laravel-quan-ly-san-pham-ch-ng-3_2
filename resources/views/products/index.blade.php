@extends('layout.master')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Danh sách sản phẩm</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary">Thêm mới</a>
</div>

<form action="{{ route('products.index') }}" method="GET" class="row g-3 mb-4">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Tìm sản phẩm theo tên..." value="{{ request('search') }}">
    </div>
    <div class="col-md-4">
        <select name="sort" class="form-select">
            <option value="">Sắp xếp theo giá</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-secondary w-100">Lọc</button>
    </div>
</form>

<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>Ảnh</th> 
            <th>Tên</th> 
            <th>Giá</th> 
            <th>Danh mục</th> 
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" width="60" height="60" style="object-fit: cover;">
                @else
                    <span class="text-muted">No image</span>
                @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ number_format($product->price) }} VNĐ</td>
            <td>{{ $product->category->name }}</td> 
            <td>
                <div class="d-flex gap-1">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Sửa</a>

                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" 
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')"> 
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center mt-3">
    {{ $products->appends(request()->all())->links() }}
</div>
@endsection