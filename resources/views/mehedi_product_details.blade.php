@extends('shihab_layout')

@section('title', $sshihabb007_product->model . ' Details')

@push('styles')
    <style>
        .product-details-container { max-width: 800px; margin: 20px auto; padding: 20px; font-family: sans-serif; background: white; border-radius: 8px; box-shadow: 2px 2px 8px rgba(0,0,0,0.1); }
        .product-image { text-align: center; margin-bottom: 20px; }
        .details-table { width: 100%; border-collapse: collapse; }
        .details-table th, .details-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .shihab-btn { padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none;}
        .shihab-btn:hover { background-color: #218838; }
    </style>
@endpush

@section('content')
    <div class="product-details-container" id="mehedi-details">
        <a href="{{ route('home') }}" class="shihab-btn" style="background-color: #007bff; margin-bottom: 20px; display: inline-block;">&larr; Back to Home</a>
        
        <div class="product-image">
            <img src="{{ asset($sshihabb007_product->image) }}" alt="{{ $sshihabb007_product->model }}" style="max-width: 300px;">
        </div>
        
        <h2 style="text-align: center;">{{ $sshihabb007_product->model }} ({{ $sshihabb007_product->brand }})</h2>
        <h3 style="text-align: center; color: red;">&#2547; {{ $sshihabb007_product->price }}</h3>
        
        <div style="text-align: center; margin: 20px 0;">
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="mobile_id" value="{{ $sshihabb007_product->id }}">
                <input type="number" name="quantity" value="1" min="1" style="padding: 10px; width: 60px;">
                <button type="submit" class="shihab-btn">Add to Cart</button>
            </form>
        </div>

        <table class="details-table">
            <tr><th>OS</th><td>{{ $sshihabb007_product->os }}</td></tr>
            <tr><th>Display</th><td>{{ $sshihabb007_product->display_size }} - {{ $sshihabb007_product->display_type }}</td></tr>
            <tr><th>Processor</th><td>{{ $sshihabb007_product->cpu }} ({{ $sshihabb007_product->chipset }})</td></tr>
            <tr><th>Memory</th><td>{{ $sshihabb007_product->internal_memory }}</td></tr>
            <tr><th>Camera</th><td>{{ $sshihabb007_product->primary_camera }} (Primary) / {{ $sshihabb007_product->secondary_camera }} (Secondary)</td></tr>
            <tr><th>Battery</th><td>{{ $sshihabb007_product->alert }} - {{ $sshihabb007_product->loudspeaker }}</td></tr>
        </table>
    </div>
@endsection
