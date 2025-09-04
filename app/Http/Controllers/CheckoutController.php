<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItems;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        // $cart = Session::get('cart', []);
        $cart = request()->session()->get('cart', []);
        $total = 0;

        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $user = User::where('id', Auth::id())->first();

        return view('checkout', compact('cart', 'total', 'user'));
    }

    public function store()
    {
        $cart = request()->session()->get('cart', []);
        $total = 0;

        if(empty($cart)){
            return redirect()->back()->with('error', 'Your cart is empty!');
        }

        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $sale = Sale::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        foreach($cart as $item) {
            SaleItems::create([
                'sale_id' => $sale->id,
                'product_id' => $item['id'],
                'size' => $item['size'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }

        // Clear cart after checkout
        // Session::forget('cart');
        $cart = request()->session()->forget('cart');

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }
}
