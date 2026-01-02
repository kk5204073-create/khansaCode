<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
class CheckoutController extends Controller
{
        public function index()
    {
        // Get cart from session
        $cart = session()->get('cart', []);
 
        // If cart is empty, redirect to products page
        if(!$cart) {
            return redirect('/')->with('error', 'Your cart is empty!');
        }
 
        return view('frontend.checkout.index', compact('cart'));
    }
 
    // ✅ Place order (store in DB)
    public function store(Request $request)
    {
        // Validate input fields
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);
 
        // Get cart from session
        $cart = session()->get('cart');
 
        if(!$cart) {
            return redirect('/')->with('error', 'Your cart is empty!');
        }
 
        // Calculate total amount
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
 
        // Create new order
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'total_amount' => $total,
            'items' => $cart, // save cart items as JSON
            'status' => 'Pending',
        ]);
 
        // Clear cart after placing order
        session()->forget('cart');
 
        // Redirect to thank you page or show message
        return redirect()->route('checkout.thankyou', $order->id)
                         ->with('success', 'Order placed successfully!');
    }
 
    // ✅ Show single order (for thank you page)
    public function show($id)
    {
        $order = Order::findOrFail($id);
        return view('frontend.checkout.thankyou', compact('order'));
    }
 
    // ✅ Admin: List all orders
    public function allOrders()
    {
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }
 
    // ✅ Admin: Update order status
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status; // e.g., Pending, Completed
        $order->save();
 
        return back()->with('success', 'Order status updated!');
    }
 
    // ✅ Admin: Delete order
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
 
        return back()->with('success', 'Order deleted!');
    }

}
