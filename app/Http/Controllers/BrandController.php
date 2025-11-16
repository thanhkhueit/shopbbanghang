<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function show($brand)
    {
        // Implement logic to show brand details or products by brand
        return view('brands.show', compact('brand'));
    }
}
