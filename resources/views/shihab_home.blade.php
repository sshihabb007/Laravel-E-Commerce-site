@extends('shihab_layout')

@section('title', 'Shihab Smartphone Shop - Home')

@push('styles')
<style>
    .product-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; padding: 20px; }
    .product-card { border: 1px solid #ccc; padding: 15px; text-align: center; border-radius: 8px; box-shadow: 2px 2px 8px rgba(0,0,0,0.1); background: white; }
</style>
@endpush

@section('content')
    <link rel="stylesheet" href="{{ asset('CSS/BrandsView.css') }}">
    <div style="display: flex; padding: 20px;">
        <div class="menusecc templatee clearr" style="width: 200px; margin-right: 20px;">
            <h2>Brands</h2>
            @foreach($brands as $brand)
                <ul><li><a href="{{ route('product.brand', $brand->brand_name) }}">{{ $brand->brand_name }}</a></li></ul>
            @endforeach
        </div>

        <div class="right box" style="flex: 1;">
            <div class="product-grid" id="mehedi-products">
                @forelse($shihab_products as $product)
                    <div class="product-card">
                        <a href="{{ route('product.show', $product->id) }}" style="text-decoration: none; color: inherit;">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->model }}" style="height:150px; object-fit: contain;">
                            <h3>{{ $product->model }}</h3>
                            <p style="color:red; font-weight: bolder;">&#2547; {{ $product->price }}</p>
                        </a>
                    </div>
                @empty
                    <p>No products found.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
