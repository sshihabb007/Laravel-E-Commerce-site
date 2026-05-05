@extends('shihab_layout')

@section('title', 'Your Cart')

@section('content')
<div style="max-width: 800px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px;">
    <h2 style="text-align:center;">Your Cart</h2>
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <tr>
            <th style="border: 1px solid #ddd; padding: 10px;">Model</th>
            <th style="border: 1px solid #ddd; padding: 10px;">Quantity</th>
            <th style="border: 1px solid #ddd; padding: 10px;">Price</th>
            <th style="border: 1px solid #ddd; padding: 10px;">Total Price</th>
            <th style="border: 1px solid #ddd; padding: 10px;">Date</th>
        </tr>
        @forelse($carts as $cart)
        <tr>
            <td style="border: 1px solid #ddd; padding: 10px;">{{ $cart->model }}</td>
            <td style="border: 1px solid #ddd; padding: 10px;">{{ $cart->quantity }}</td>
            <td style="border: 1px solid #ddd; padding: 10px;">&#2547; {{ $cart->price }}</td>
            <td style="border: 1px solid #ddd; padding: 10px;">&#2547; {{ $cart->tprice }}</td>
            <td style="border: 1px solid #ddd; padding: 10px;">{{ $cart->date }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="border: 1px solid #ddd; padding: 10px; text-align: center;">Cart is empty</td>
        </tr>
        @endforelse
    </table>
</div>
@endsection
