@extends('layout.master')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h5>Tổng số sản phẩm: {{ $totalProducts }}</h5> </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <h5>Tổng số danh mục: {{ $totalCategories }}</h5> </div>
        </div>
    </div>
</div>

<h4>5 sản phẩm mới nhất</h4> <ul class="list-group">
    @foreach($latestProducts as $p)
        <li class="list-group-item d-flex justify-content-between">
            {{ $p->name }}
            <span class="badge bg-info text-dark">{{ $p->created_at->format('d/m/Y') }}</span>
        </li>
    @endforeach
</ul>
@endsection