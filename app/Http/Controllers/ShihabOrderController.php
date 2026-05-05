<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;

class ShihabOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('email', auth()->user()->email)->get();
        return view('shihab_order_history', compact('orders'));
    }

    public function fullOrder()
    {
        $orders = Order::all();
        return view('sshihabb007_full_order', compact('orders'));
    }
}
