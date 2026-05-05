<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\MobileFeature;
use Illuminate\Http\Request;

class ShihabProductController extends Controller
{
    public function index()
    {
        $brands = Brand::all();
        $shihab_products = MobileFeature::with('brand')->orderBy('sold_quantity', 'desc')->take(12)->get();
        return view('shihab_home', compact('shihab_products', 'brands'));
    }

    public function show($id)
    {
        $sshihabb007_product = MobileFeature::findOrFail($id);
        return view('mehedi_product_details', compact('sshihabb007_product'));
    }

    public function search(Request $request)
    {
        $brands = Brand::all();
        $query = $request->input('q');
        $shihab_products = MobileFeature::where('model', 'LIKE', "%{$query}%")->get();
        return view('shihab_home', compact('shihab_products', 'brands'));
    }

    public function brandFilter($brand_name)
    {
        $brands = Brand::all();
        $shihab_products = MobileFeature::where('brand', $brand_name)->get();
        return view('shihab_home', compact('shihab_products', 'brands'));
    }

    public function addToCart(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $mobile = MobileFeature::findOrFail($request->mobile_id);
        $quantity = $request->quantity;
        
        \App\Models\Cart::create([
            'mobile_id' => $mobile->id,
            'email' => auth()->user()->email,
            'model' => $mobile->model,
            'quantity' => $quantity,
            'price' => $mobile->price,
            'tprice' => $mobile->price * $quantity,
            'date' => now(),
        ]);

        return redirect()->back()->with('success', 'Added to cart successfully!');
    }
}
