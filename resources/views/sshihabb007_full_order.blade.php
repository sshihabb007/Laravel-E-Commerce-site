@extends('shihab_layout')

@section('title', 'All Orders')

@section('content')
<div style="max-width: 800px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px;">
    <h2 style="text-align:center;">All User Orders</h2>
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <tr>
            <th style="border: 1px solid #ddd; padding: 10px;">Order ID</th>
            <th style="border: 1px solid #ddd; padding: 10px;">User Email</th>
            <th style="border: 1px solid #ddd; padding: 10px;">Date</th>
            <th style="border: 1px solid #ddd; padding: 10px;">Status</th>
            <th style="border: 1px solid #ddd; padding: 10px;">Price</th>
        </tr>
        @forelse($orders as $order)
        <tr>
            <td style="border: 1px solid #ddd; padding: 10px;">#{{ $order->id }}</td>
            <td style="border: 1px solid #ddd; padding: 10px;">{{ $order->email }}</td>
            <td style="border: 1px solid #ddd; padding: 10px;">{{ $order->date }}</td>
            <td style="border: 1px solid #ddd; padding: 10px;">{{ $order->status }}</td>
            <td style="border: 1px solid #ddd; padding: 10px;">&#2547; {{ $order->price }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="border: 1px solid #ddd; padding: 10px; text-align: center;">No orders found</td>
        </tr>
        @endforelse
    </table>
</div>
@endsection
