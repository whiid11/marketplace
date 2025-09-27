<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $products = auth()->user()->products;
        $orders = auth()->user()->products()->with('orders')->get()->pluck('orders')->flatten()->unique('id');

        return view('seller.dashboard', compact('products', 'orders'));
    }
}
