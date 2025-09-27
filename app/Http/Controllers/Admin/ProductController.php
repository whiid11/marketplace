<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('seller')->get();
        return view('admin.products.index', compact('products'));
    }

    public function approve(Product $product)
    {
        $product->update(['status' => 'approved']);
        return redirect()->route('admin.products.index')->with('success', 'Product approved successfully.');
    }

    public function reject(Product $product)
    {
        $product->update(['status' => 'rejected']);
        return redirect()->route('admin.products.index')->with('success', 'Product rejected successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}
