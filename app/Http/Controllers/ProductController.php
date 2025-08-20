<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::whereNotNull('published_at')->findOrFail($id);
        return view('products.show', compact('product'));
    }
}
