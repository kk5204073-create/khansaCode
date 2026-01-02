<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
class ProductController extends Controller
{
 public function add()
{
    $products = Product::all();
    $categories = Category::all();
    return view('backend.product.add', compact('products', 'categories'));
}
    public function edit($id)
    {
      $products = Product::all($id);
      return view ('backend.product.edit',compact('products'));
    }
     public function index()
    {
      $products = Product::all();
      return view ('backend.product.index',compact('products'));
    }
    
  public function store(Request $request)
{ 
    $request->validate([
    'heading' => 'required|string|max:255',
    'description' => 'required|string',
    'image' => 'required|image|mimes:jpg,png,webp',
    'price' => 'required|numeric',
    'quantity' => 'required|numeric',
   'category_id' => 'required',
]);


    $path = null;
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('Products', 'public');
    }

    $product = new Product();
    $product->heading = $request->heading;
    $product->description = $request->description;
    $product->image = $path;
    $product->quantity = $request->quantity;
    $product->price = $request->price;
    $product->category_id = $request->category_id;

    $product->save();

    return redirect()->route('product.index');
}

public function destroy($id){
        $product = Product::findOrFail($id);
        $product-> delete();
        return redirect()->route('product.index')->with('success', 'productdeleted successfully');
    }

}
