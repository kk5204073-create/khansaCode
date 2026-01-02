<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
class CartController extends Controller
{
      // Show all items in cart
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('frontend.cart.index', compact('cart'));
    }
 
    // Add product to cart
    public function add($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
 
        // If product already in cart, increase quantity
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'heading' => $product->heading,
                'image' => $product->image,
                'price' => $product->price,
                'quantity' => 1
            ];
        }
 
        session()->put('cart', $cart);
         return redirect()->route('cart.index')->with('success', 'productdeleted successfully');
    }
 
    // Update quantity
    public function update(Request $request)
    {
        if($request->id && $request->quantity) {
            $cart = session()->get('cart');
            $cart[$request->id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Cart updated!');
    }
 
    // Remove a product from cart
    public function remove(Request $request)
    {
        $cart = session()->get('cart');
        if(isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Product removed!');
    }
 
    // Clear entire cart
    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared!');
    }
}

