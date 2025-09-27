<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        return view('checkout.index');
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart');
        if (!$cart) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = 0;
        foreach ($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        $order = auth()->user()->orders()->create([
            'total' => $total,
            'status' => 'being packed',
        ]);

        foreach ($cart as $id => $details) {
            $order->products()->attach($id, ['quantity' => $details['quantity']]);
            $product = \App\Models\Product::find($id);
            $product->decrement('quantity', $details['quantity']);
        }

        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Order placed successfully!');
    }

    public function success()
    {
        return redirect()->route('cart.index')->with('success', 'Order placed successfully!');
    }
}
