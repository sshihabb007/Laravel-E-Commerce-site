<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\MobileFeature;
use Illuminate\Http\Request;

class ShihabAdminProductController extends Controller
{
    public function addProductView()
    {
        $brands = Brand::all();
        return view('mehedi_add_product', compact('brands'));
    }

    public function updateProductView()
    {
        $products = MobileFeature::all();
        return view('shihab_update_product', compact('products'));
    }
}
