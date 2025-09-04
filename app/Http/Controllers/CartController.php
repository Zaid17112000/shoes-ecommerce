<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function store(Request $request) {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'size' => 'required|integer'
        ]);
        $productId = $request->id;
        $quantity = (int) $request->quantity;

        // ✅ Store in session
        $cart = Session::get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $product = Product::findOrFail($productId);

            $cart[$productId] = [
                "id" => $product->id,
                "name" => $product->name,
                "price" => $product->price,
                "image" => $product->image,
                "size" => $request->size,
                "quantity" => $quantity,
            ];

            // $cart[$productId] = [
            //     "name" => $request->name,
            //     "price" => $request->price,
            //     "quantity" => $request->$quantity,
            // ];
        }

        Session::put('cart', $cart);

        // if (Auth::check() && $request->quantity > 0) {
        //     $cartItem = Cart::where('product_id', $request->id)
        //         ->where('user_id', Auth::id())
        //         ->first();

        //     if ($cartItem) {
        //         $cartItem->quantity += $quantity;
        //         $cartItem->save();
        //     } else {
        //         Cart::create([
        //             'user_id' => Auth::id(),
        //             'product_id' => $productId,
        //             'quantity' => $quantity,
        //         ]);
        //     }
        // } else {
        //     return redirect()->back()->with('error', 'You are not authenticated or the product not exist');
        // }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function index() {
        $panier = Cart::with('product')->get();

        // dd($panier);

        return view('panier', compact('panier'));
    }

    public function destroy(Request $request) {
        $productId = $request->id;

        $cart = Session::get('cart', []);
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put('cart', $cart);
        }

        if (Auth::check()) {
            Cart::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->delete();
        }

        return redirect()->back()->with('success', 'Product removed from cart!');
    }
}
