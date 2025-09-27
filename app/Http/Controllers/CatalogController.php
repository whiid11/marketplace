<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index()
    {
        $products = Product::with('store')->get()->groupBy(function($product) {
            return ucwords($product->category);
        });
        return view('catalog.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load('reviews.user');
        return view('catalog.show', compact('product'));
    }
}
