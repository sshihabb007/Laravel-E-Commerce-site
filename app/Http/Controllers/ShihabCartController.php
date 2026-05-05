<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class ShihabCartController extends Controller
{
    public function index()
    {
        $carts = Cart::where('email', auth()->user()->email)->get();
        return view('mehedi_cart', compact('carts'));
    }
}
