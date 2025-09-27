<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    public function orders()
    {
        $orders = Auth::user()->orders()->with('products')->latest()->get();

        return view('buyer.orders.index', compact('orders'));
    }
}
