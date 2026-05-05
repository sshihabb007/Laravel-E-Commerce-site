@extends('shihab_layout')

@section('title', 'Update Product')

@section('content')
<div style="max-width: 600px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px;">
    <h2 style="text-align:center;">Select Product to Update</h2>
    <form action="#" method="POST">
        @csrf
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #333; margin-bottom: 10px; display: block;">Select Product Model:</label>
            <select name="product_id" id="shihab-product-select" style="width: 100%; padding: 8px; margin-top: 5px;">
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->model }} - &#2547; {{ $product->price }}</option>
                @endforeach
            </select>
        </div>
        <button type="button" onclick="alert('Demo Mode: Backend update logic not fully implemented yet.')" style="background: #0198D1; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; width: 100%; margin-top: 10px; transition: 0.3s; box-shadow: 0 4px 6px rgba(1, 152, 209, 0.3);">Edit Selected Product</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const element = document.getElementById('shihab-product-select');
        const choices = new Choices(element, {
            searchEnabled: true,
            itemSelectText: '',
            placeholderValue: 'Search for a smartphone model...',
            shouldSort: false,
        });
    });
</script>
@endsection
