@extends('shihab_layout')

@section('title', 'Add Product')

@section('content')
<div style="max-width: 600px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px;">
    <h2 style="text-align:center;">Add New Product</h2>
    <form action="#" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #333; margin-bottom: 10px; display: block;">Brand:</label>
            <select name="brand" id="shihab-brand-select" style="width: 100%; padding: 8px; margin-top: 5px;">
                @foreach($brands as $brand)
                    <option value="{{ $brand->brand_name }}">{{ $brand->brand_name }}</option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #333; margin-bottom: 5px; display: block;">Model Name:</label>
            <input type="text" name="model" style="width: 100%; padding: 12px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;" required>
        </div>
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #333; margin-bottom: 5px; display: block;">Price:</label>
            <input type="number" name="price" style="width: 100%; padding: 12px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;" required>
        </div>
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #333; margin-bottom: 5px; display: block;">OS:</label>
            <input type="text" name="os" style="width: 100%; padding: 12px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;">
        </div>
        <button type="button" onclick="alert('Demo Mode: Backend save logic not fully implemented yet.')" style="background: #0198D1; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; width: 100%; margin-top: 10px; transition: 0.3s; box-shadow: 0 4px 6px rgba(1, 152, 209, 0.3);">Add Product</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const element = document.getElementById('shihab-brand-select');
        const choices = new Choices(element, {
            searchEnabled: true,
            itemSelectText: '',
            placeholderValue: 'Select a brand...',
            shouldSort: false,
        });
    });
</script>
@endsection
